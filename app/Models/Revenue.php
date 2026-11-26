<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revenue extends Model
{

    protected $table = 'revenue';
    public $timestamps = false;
    use HasFactory;


    protected $fillable = [
        'startup_id',
        'fiscal_year',
        'financial_year',
        'total_revenue',
        'percentage_of_revenue_share',
        'revenue_share',
        'status_of_revenue_share',
        'balancesheet',
        'turnover',
        'netprofit',
        'attribute1',
        'attribute2',   
        'attribute3',
        'attribute4',
        'attribute5',
    ];

   
}
