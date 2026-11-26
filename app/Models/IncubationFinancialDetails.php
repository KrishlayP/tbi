<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationFinancialDetails extends Model
{
    use HasFactory;

    // Specify the table name if it doesn't follow Laravel's naming convention
    protected $table = 'incubation_financials';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'startup_id',
        'source',
        'equity',
        'debt',
        'fund_grant',
        'csr',
        'route_institute',
        'category',
        'type',
        'year',
        'stage',
        'funding_agency',
        'fund_documentation',
                'attribute3',
        'attribute4',
        'attribute5',
    ];

    // By default, Laravel manages created_at and updated_at fields so $timestamps is true.
}
