<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Job;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_upload_a_resume_and_save_private_recommendations(): void
    {
        $user = User::factory()->create();
        $job = Job::factory()->create([
            'title' => 'Python Developer',
            'required_skills' => ['Python', 'SQL'],
        ]);
        $analysis = [
            'extracted_text' => 'Sample Candidate. Python SQL experience. Education: Sample University.',
            'profile' => [
                'technical_skills' => ['Python', 'SQL'],
                'education' => 'Sample University',
                'certifications' => '',
                'work_experience' => '',
                'projects' => '',
            ],
            'recommendations' => [[
                'job_id' => $job->id,
                'match_score' => 82.5,
                'model_label' => 'strong_positive',
                'matching_skills' => ['Python'],
                'missing_skills' => ['SQL'],
                'explanation' => 'Text similarity: 80.0%. Matched 1 of 2 listed skills.',
            ]],
        ];
        Storage::fake('local');
        Http::preventStrayRequests();
        Http::fake([
            config('services.career_match_ml.url').'/analyze' => Http::response($analysis),
        ]);

        $response = $this->actingAs($user)->post(route('resumes.store'), [
            'resume' => $this->syntheticPdf(),
        ]);

        $response->assertRedirectToRoute('dashboard')
            ->assertSessionHas('status', 'Resume analyzed. Your recommendations are ready.');

        $resume = Resume::query()->sole();
        $this->assertModelExists($resume);
        $this->assertSame('completed', $resume->status);
        $this->assertSame($analysis['extracted_text'], $resume->extracted_text);
        $this->assertSame(['Python', 'SQL'], $resume->extracted_profile['technical_skills']);
        $encryptedText = DB::table('resumes')->where('id', $resume->id)->value('extracted_text');
        $this->assertNotSame($analysis['extracted_text'], $encryptedText);

        $recommendation = $resume->recommendations()->sole();
        $this->assertSame('strong_positive', $recommendation->model_label);
        $this->assertSame(82.5, $recommendation->match_score);
        $this->assertSame(['Python'], $recommendation->matching_skills);
        Storage::disk('local')->assertExists($resume->disk_path);

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === config('services.career_match_ml.url').'/analyze'
            && $request->method() === 'POST'
            && $request->isMultipart()
            && $request->hasFile('file', null, 'sample-candidate.pdf')
            && collect($request->data())->contains(fn (array $part): bool => ($part['name'] ?? null) === 'jobs')
        );
    }

    public function test_resume_upload_redirects_guests_to_sign_in(): void
    {
        $response = $this->post(route('resumes.store'), [
            'resume' => $this->syntheticPdf(),
        ]);

        $response->assertRedirectToRoute('login');
        $this->assertDatabaseCount('resumes', 0);
    }

    public function test_resume_upload_rejects_unsupported_files_before_storage_or_analysis(): void
    {
        Storage::fake('local');
        Http::preventStrayRequests();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('dashboard'))->post(route('resumes.store'), [
            'resume' => UploadedFile::fake()->createWithContent('notes.txt', 'This is not a resume PDF or DOCX.'),
        ]);

        $response->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors(['resume']);
        $this->assertDatabaseCount('resumes', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_user_cannot_delete_another_users_resume(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $path = 'resumes/'.$owner->id.'/private.pdf';
        Storage::disk('local')->put($path, 'private file');
        $resume = Resume::factory()->for($owner)->create(['disk_path' => $path]);

        $response = $this->actingAs($otherUser)->delete(route('resumes.destroy', $resume));

        $response->assertNotFound();
        $this->assertModelExists($resume);
        Storage::disk('local')->assertExists($path);
    }

    private function syntheticPdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'sample-candidate.pdf',
            "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF",
        );
    }
}
