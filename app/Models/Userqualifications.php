<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Userqualifications extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'user_qualifications';
    protected $fillable = [
        'user_id',
        'highschool_passout',
        'intermediate_passout',
        'graduation_year',
        'post_graduation_year',
        'phd',
        'diploma',
        'diploma_year',
        'expertise1',
        'short_note_expertise_1',
        'expertise2',
        'short_note_expertise_2',
        'expertise3',
        'short_note_expertise_3',
    ];
    
    
}
