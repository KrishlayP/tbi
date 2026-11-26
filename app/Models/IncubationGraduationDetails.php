<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationGraduationDetails extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'incubation_graduation_details';

    // Primary key field
    protected $primaryKey = 'id';

    // Disable timestamps as they are not part of the schema
    public $timestamps = false;

    // Specify the fillable attributes
    protected $fillable = [
        'startup_id',
        'user_id',
        'legal_team_action',
        'legal_team_id',
        'graduation_date',
        'graduation_document',
        'graduation_comment',
        'incubation_ref_no',
    ];

    // Specify the date attributes
    protected $dates = [
        'graduation_date'
    ];
}
