<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $table = 'program';
    public $timestamps = true;

    protected $fillable = [
        'startup_id',
        'name',
        'discription',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];
}
