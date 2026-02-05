<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'name',
        'email',
        'resume_path',
        'matching_score',
        'report_path',
        'status',
    ];

    public function job()
    {
        return $this->belongsTo(CompanyJob::class, 'job_id');
    }
}
