<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StartupProductStage extends Model
{
    use HasFactory;

    protected $table = 'startup_product_stage';

    protected $fillable = [
        'startup_id',
        'stage_name',
    ];

    public $timestamps = true; // Since you have `created_at` and `updated_at` columns

    // If needed, you can define relationships here, e.g.:
    // public function startup() {
    //     return $this->belongsTo(Startup::class, 'startup_id', 'id');
    // }
}
