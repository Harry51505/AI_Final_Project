<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResumeRequest;
use App\Models\Job;
use App\Models\Resume;
use App\Services\ResumeAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class ResumeController extends Controller
{
    public function store(StoreResumeRequest $request, ResumeAnalysisService $analysisService): RedirectResponse
    {
        $file = $request->file('resume');
        $diskPath = $file->store('resumes/'.$request->user()->getKey(), 'local');
        $resume = $request->user()->resumes()->create([
            'original_filename' => $file->getClientOriginalName(),
            'disk_path' => $diskPath,
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size_bytes' => $file->getSize(),
            'status' => 'processing',
        ]);

        $jobs = Job::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $jobProfiles = $jobs->map(fn (Job $job): array => [
            'id' => $job->id,
            'title' => $job->title,
            'description' => $job->description,
            'required_skills' => $job->required_skills,
            'qualifications' => $job->qualifications,
        ])->all();

        try {
            $analysis = $analysisService->analyze(
                $diskPath,
                $file->getClientOriginalName(),
                $file->getMimeType() ?? 'application/octet-stream',
                $jobProfiles,
            );

            Validator::make($analysis, [
                'extracted_text' => ['required', 'string'],
                'profile' => ['required', 'array'],
                'profile.technical_skills' => ['present', 'array'],
                'recommendations' => ['present', 'array'],
                'recommendations.*.job_id' => ['required', 'integer', Rule::in($jobs->modelKeys())],
                'recommendations.*.match_score' => ['required', 'numeric', 'between:0,100'],
                'recommendations.*.model_label' => [
                    'required',
                    'string',
                    Rule::in(['weak_positive', 'medium_positive', 'strong_positive']),
                ],
                'recommendations.*.matching_skills' => ['present', 'array'],
                'recommendations.*.missing_skills' => ['present', 'array'],
                'recommendations.*.explanation' => ['required', 'string', 'max:1000'],
            ])->validate();

            DB::transaction(function () use ($analysis, $resume): void {
                $resume->update([
                    'extracted_text' => $analysis['extracted_text'],
                    'extracted_profile' => $analysis['profile'],
                    'status' => 'completed',
                    'analyzed_at' => now(),
                ]);

                foreach ($analysis['recommendations'] as $recommendation) {
                    $resume->recommendations()->create([
                        'job_listing_id' => $recommendation['job_id'],
                        'match_score' => $recommendation['match_score'],
                        'model_label' => $recommendation['model_label'],
                        'matching_skills' => $recommendation['matching_skills'],
                        'missing_skills' => $recommendation['missing_skills'],
                        'explanation' => $recommendation['explanation'],
                    ]);
                }
            });
        } catch (Throwable $error) {
            $resume->update(['status' => 'failed']);
            Log::warning('Resume analysis failed.', [
                'resume_id' => $resume->getKey(),
                'exception' => $error::class,
            ]);

            return redirect()->route('dashboard')->with(
                'status',
                'The resume is stored privately, but analysis could not finish. Start the Python API and upload it again.',
            );
        }

        return redirect()->route('dashboard')->with('status', 'Resume analyzed. Your recommendations are ready.');
    }

    public function destroy(Request $request, Resume $resume): RedirectResponse
    {
        abort_unless($resume->user_id === $request->user()->getKey(), 404);

        if (! Storage::disk('local')->delete($resume->disk_path)) {
            return redirect()->route('dashboard')->with(
                'status',
                'The resume file could not be deleted, so its record was kept.',
            );
        }

        $resume->delete();

        return redirect()->route('dashboard')->with('status', 'Resume and its analysis were deleted.');
    }
}
