<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrantAgreement extends Model
{
    use HasFactory;

    protected $table = 'grant_agreement';
    public $timestamps = false;

    protected $fillable = [
        'startup_id',
        'board_resolution',
        'Cancelled_Cheque',
        'grant_agree_draft',
        'fellowship_agmnt',
        'founders_consent',
        'reupload_reason',
    ];
}