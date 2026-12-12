<?php

namespace App\Models;

use Database\Factories\JobFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'company', 'location', 'employment_type', 'description', 'required_skills', 'qualifications', 'posted_at', 'application_url', 'source_label', 'source_url', 'verified_at', 'is_sample', 'is_active'])]
class Job extends Model
{
    protected $table = 'job_listings';

    /** @use HasFactory<JobFactory> */
    use HasFactory;

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class, 'job_listing_id');
    }

    protected function casts(): array
    {
        return [
            'required_skills' => 'array',
            'posted_at' => 'date',
            'verified_at' => 'datetime',
            'is_sample' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
