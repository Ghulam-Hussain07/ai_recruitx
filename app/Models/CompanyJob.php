<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'required_skills',
        'min_experience',
        'education_level',
        'education_field',
        'last_date',
        'min_age',
        'max_age',
        'posted_by',

         // NEW FIELDS

        'interview_start_date',
        'interview_end_date',
        'interview_slots',
        'interview_select_mode',
        'interview_top_n',
        'interview_percentage',
    ];

    protected $casts = [
        'required_skills' => 'array', // JSON to array
        'interview_slots' => 'array',
    ];

    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    //this function added for dashbord to show who posted this job
    public function postedByUser()
    {
    return $this->belongsTo(User::class, 'posted_by');
    }


    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

}
