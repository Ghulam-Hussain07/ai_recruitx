<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Invitation;
use App\Models\CompanyJob;


class Company extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'name',
        'registration_number',
        'email',
        'business_type',
        'address'
    ];

      public function users()
    {
        return $this->belongsToMany(User::class, 'company_users')
                    ->withPivot('role') // admin/member/hr/intern/
                    ->withTimestamps();
    }
    public function invitations()
    {
    return $this->hasMany(Invitation::class);
    }

    public function jobs()
    {
        return $this->hasMany(companyJob::class);
    }
}

