<?php

namespace App\Models;

use Database\Factories\ResumeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'original_filename', 'disk_path', 'mime_type', 'file_size_bytes', 'extracted_text', 'extracted_profile', 'status', 'analyzed_at'])]
#[Hidden(['extracted_text', 'extracted_profile', 'disk_path'])]
class Resume extends Model
{
    /** @use HasFactory<ResumeFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class)
            ->orderByDesc('match_score')
            ->orderByDesc('id');
    }

    protected function casts(): array
    {
        return [
            'extracted_text' => 'encrypted',
            'extracted_profile' => 'encrypted:array',
            'file_size_bytes' => 'integer',
            'analyzed_at' => 'datetime',
        ];
    }
}
