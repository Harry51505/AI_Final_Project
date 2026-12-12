<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use JsonException;

class ResumeAnalysisService
{
    /**
     * @param  array<int, array{id: int, title: string, description: string, required_skills: array<int, string>, qualifications: ?string}>  $jobs
     * @return array<string, mixed>
     *
     * @throws JsonException
     */
    public function analyze(string $diskPath, string $originalFilename, string $mimeType, array $jobs): array
    {
        $response = Http::connectTimeout(5)
            ->timeout((int) config('services.career_match_ml.timeout', 60))
            ->attach(
                'file',
                Storage::disk('local')->get($diskPath),
                $originalFilename,
                ['Content-Type' => $mimeType],
            )
            ->post(rtrim((string) config('services.career_match_ml.url'), '/').'/analyze', [
                'jobs' => json_encode($jobs, JSON_THROW_ON_ERROR),
            ]);

        $response->throw();

        return $response->json();
    }
}
