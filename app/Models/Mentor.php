<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'mentors';

    protected $fillable = [
        'startup_id',
        'name',
        'expertise',
        'Email',
        'Phone',
        'attribute1',
        'attribute2',
        'attribute3'
    ];

    // You can add relationships or other methods related to this model here
}
