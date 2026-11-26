<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationPeriod extends Model
{
    use HasFactory;

    protected $table = 'incubation_period';

    // Set timestamps to true because your schema includes created_at and updated_at
    public $timestamps = true;

    protected $fillable = [
        'startup_id',
        'agreement_date',
        'expiry_date',
        'equity',
        'revenue',
        'revenue_years',
        'start_year',
        'end_year',
        'threshold_amount',
        'share',
        'remark',
        'year_of_incubation',
        'mode_of_incubation',
        're_incubation_status',
        'agreement_file',
    ];

    // Add accessors/mutators/relationships here as needed
}
