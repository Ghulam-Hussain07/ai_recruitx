<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resume extends Model
{
    protected $fillable = [
        'job_title',
        'skills',
        'min_experience',
        'education_level',
        'education_field',
        'status',
        'report_path',
        'user_id'
    ];

    protected $casts = [
        'skills' => 'array'
    ];

    public function files(): HasMany
    {
        return $this->hasMany(ResumeFile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}