<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $table = 'departments';

    protected $fillable = [
        'department',
        'assign_to_position',
        'active_status',
    ];
    public function department()
{
    return $this->belongsTo(Department::class);
}

}
