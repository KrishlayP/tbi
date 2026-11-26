<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Copyright extends Model
{
    use HasFactory;

    protected $table = 'copyrights';
    public $timestamps = true;

    protected $fillable = [
        'startup_id',
        'type',
        'ref_no',
        'application_id',
        'copyright_title',
        'owner_name',
        'registration_number',
        'issue_date',
        'duration',
        'description',
    ];

    protected $dates = [
        'issue_date',
        'created_at',
        'updated_at',
    ];
}
