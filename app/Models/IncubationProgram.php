<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationProgram extends Model
{
    use HasFactory;

    protected $table = 'incubation_program'; // Matches your DB table name
    public $timestamps = true;

    protected $fillable = [
        'name',
        'description',
        'status',
        'avatar',
        'start_date',
        'end_date',
        'manager_id',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function manager()
{
    return $this->belongsTo(User::class, 'manager_id');
}

public function applications()
{
    return $this->hasMany(Program::class, 'name', 'name')
        ->join('incubation_form', 'program.startup_id', '=', 'incubation_form.id');
}


}
