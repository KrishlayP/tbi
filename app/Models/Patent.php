<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patent extends Model
{
    use HasFactory;

    protected $table = 'patents';
    public $timestamps = true;

    protected $fillable = [
        'startup_id',
        'patent_title',
        'patent_abstract',
        'complete_specification',
        'application_number',
        'patent_number',
        'issue_date',
        'publication_number',
        'applicant_name',
        'applicant_country',
        'applicant_address',
        'inventor_name',
        'inventor_country',
        'inventor_address',
        'filing_date',
        'ipc_classification',
        'pct_application_number',
        'pct_publication_number',
    ];

    protected $dates = [
        'issue_date',
        'filing_date',
        'created_at',
        'updated_at',
    ];
}
