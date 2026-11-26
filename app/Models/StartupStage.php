<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StartupStage extends Model
{
    use HasFactory;

    protected $table = 'startup_stage';

    protected $fillable = [
        'startup_id',
        'stage_name',
        'focus_keyarea',
    ];

    public $timestamps = false; // Assuming there are no created_at and updated_at fields in this table
}
