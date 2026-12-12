<?php

namespace Database\Factories;

use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'company' => null,
            'location' => null,
            'employment_type' => 'Reference profile',
            'description' => fake()->paragraph(),
            'required_skills' => ['Python', 'SQL'],
            'qualifications' => null,
            'posted_at' => null,
            'application_url' => null,
            'source_label' => 'CareerMatch illustrative profile (sample, not a vacancy)',
            'source_url' => null,
            'is_sample' => true,
            'is_active' => true,
        ];
    }
}
