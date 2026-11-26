<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationApplicationFeedback extends Model
{
    use HasFactory;

    protected $table = 'incubation_application_feedback';

    // Enable timestamps since your table uses `created_at` and `updated_at`
    public $timestamps = true;

    protected $fillable = [
        'startup_id',
        'user_id',
        'user_role',
        'feedback1',
        'feedback2',
        'feedback3',
        'feedback4',
        'feedback5',
        'feedback6',
        'feedback7',
        'feedback8',
        'feedback9',
        'feedback10',
        'comment',
    ];
}
