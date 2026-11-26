<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incubation extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'incubation_form';

    // Disable timestamps if not used in the table
    public $timestamps = false;

    // Specify the fillable attributes
    protected $fillable = [
        'incubation_ref_no',
        'startup_name',
        'portfolio_manager',
        'vertical_id',
        'vertical_head_id',
        'domain',
        'status',
        'apply_date',
        'already_incubated',
        'applicant_type',
        'incubated_name',
        'incubated_details',
        'description',
        'sector',
        'website',
        'women_promoter',
        'email_id',
        'stage_of_startup',
        'iitk_alumni',
        'mobile_number',
        'date_of_incorporate',
        'year_of_incorporation',
        'year_of_incubation',
        'mode_of_incubation',
        'city',
        'city_headquarters',
        'registered_office_address',
        'status_of_share_transfer',
        'pincode',
        'cin',
        'company_pan',
        'din',
        'dpiit',
        'mis_link',
        'problem_headline',
        'solution_description',
        'company_vision',
        'business_model',
        'intellectual_property',
        'potential_of_business',
        'investment_interest',
        'exit_offer',
        'suitable_reason',
        'amount_funding_raised',
        'received_debt_equity',
        'amount_debt_equity',
        'specific_support_needed',
        'video_url_link',
        'company_logo',
        'employment_permanent',
        'employment_contractual',
        'iitk_alumni_name',
        'women_promoter_name',
        'date_created',
        'date_updated',
    ];

    // Specify the date attributes if needed
    protected $dates = [
        'apply_date',
        'date_of_incorporate',
        'date_created',
        'date_updated',
    ];

    public function process()
    {
        return $this->hasOne(IncubationProcess::class, 'startup_id', 'id');
    }

    public function cofounderDetails()
    {
        return $this->hasOne(IncubationCofounderDetail::class, 'startup_id');
    }

    public function cofounders()
    {
        return $this->hasMany(IncubationCofounderDetail::class, 'startup_id');
    }

    public function scopeWithReference($query, string $reference)
    {
        return $query->where('incubation_ref_no', $reference);
    }

    public function scopeNotRejected($query)
    {
        return $query->where('status', '!=', 'Rejected');
    }
}
