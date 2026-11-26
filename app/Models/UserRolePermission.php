<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class UserRolePermission extends Model
{
    protected $table = 'user_role_permission'; // Replace with your actual table name
    protected $primaryKey = 'user_id'; // Replace with your actual primary key column name

    // Define your fillable fields if necessary
    protected $fillable = [
        'user_id',
        'role_type',
        'role_permission',
    ];

    // Other model code...
}
