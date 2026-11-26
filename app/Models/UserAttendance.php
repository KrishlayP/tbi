<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAttendance extends Model
{
    protected $table = 'user_attendance';

    protected $fillable = [
        'user_id', 'name', 'department', 'date', 'time_in', 'time_out', 'total_hrs', 'file_name', 'month', 'year',
    ];

    // If you don't have timestamps in your table, set it to false
    public $timestamps = false;
}