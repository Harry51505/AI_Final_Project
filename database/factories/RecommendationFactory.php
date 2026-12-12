<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\Recommendation;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recommendation>
 */
class RecommendationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'resume_id' => Resume::factory(),
            'job_listing_id' => Job::factory(),
            'match_score' => fake()->randomFloat(2, 10, 100),
            'matching_skills' => ['Python'],
            'missing_skills' => ['SQL'],
            'explanation' => 'Illustrative factory recommendation.',
            'model_label' => 'medium_positive',
        ];
    }
}
