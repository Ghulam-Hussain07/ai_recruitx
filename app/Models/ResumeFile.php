<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeFile extends Model
{
    protected $fillable = [
        'resume_id',
        'path',
        'original_name',
        'extracted_data'
    ];

    protected $casts = [
        'extracted_data' => 'array'
    ];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}