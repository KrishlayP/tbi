<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equity extends Model
{
    use HasFactory;

    protected $table = 'equity';
    public $timestamps = false;

    protected $fillable = [
        'total_shares',
        'paid_up_capital',
        'equity_percentage',
        'share_to_be_transferred',
        'share_transfer_status',
    ];
}
