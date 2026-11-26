<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationCofounderDetail extends Model
{
    use HasFactory;

    protected $table = 'incubation_cofounder_details';

    protected $fillable = [
        'startup_id',
        'name',
        'contact_number',
        'alternate_contact',
        'email',
        'dob',
        'address',
        'founder_profile',
        'position',
        'din',
        'onboarding_date',
        'fathers_name',
        'highest_qualification',
        'work_experience',
        'role_in_venture',
        'domain_expertise',
        'full_time_in_venture',
        'linkedin_profile_url',
        'pan_no',
        'founder_adhar',
        'shareholder_agreement',
        'cv',
        'kyc',
        'founder_image',
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];
}
