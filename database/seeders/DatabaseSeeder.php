<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $datasetPath = base_path('ml-api/data/it_roles.csv');
        $file = fopen($datasetPath, 'r');

        if ($file === false) {
            throw new RuntimeException('The supplied IT role dataset could not be opened.');
        }

        $sourceLabel = 'User-provided IT role dataset (reference profiles, not live vacancies)';
        Job::query()
            ->where('source_label', 'CareerMatch illustrative profile (sample, not a vacancy)')
            ->delete();

        $headers = fgetcsv($file, separator: ',', enclosure: '"', escape: '');

        if (! is_array($headers)) {
            fclose($file);
            throw new RuntimeException('The supplied IT role dataset has no header row.');
        }

        while (($values = fgetcsv($file, separator: ',', enclosure: '"', escape: '')) !== false) {
            if (count($headers) !== count($values)) {
                continue;
            }

            $profile = array_combine($headers, $values);
            $title = trim($profile['Job Title'] ?? '');

            if ($title === '') {
                continue;
            }

            $certifications = trim($profile['Certifications'] ?? '');
            Job::query()->updateOrCreate(
                ['title' => $title, 'source_label' => $sourceLabel],
                [
                    'company' => null,
                    'location' => null,
                    'employment_type' => 'Role reference',
                    'description' => trim($profile['Job Description'] ?? ''),
                    'required_skills' => array_values(array_filter(array_map(
                        trim(...),
                        explode(',', $profile['Skills'] ?? ''),
                    ))),
                    'qualifications' => $certifications === ''
                        ? null
                        : 'Certifications listed in the source data: '.$certifications,
                    'posted_at' => null,
                    'application_url' => null,
                    'source_url' => null,
                    'is_sample' => true,
                    'is_active' => true,
                ],
            );
        }

        fclose($file);

        $this->call(LiveJobSeeder::class);
    }
}
