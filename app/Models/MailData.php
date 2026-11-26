<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailData extends Model
{
    protected $table = 'mail_data';
    public $timestamps = false; // custom datetime columns instead of Laravel's default

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'sender_id',
        'for_id',
        'to_id',
        'name_to',
        'email_to',
        'email_cc1',
        'email_cc2',
        'email_cc3',
        'email_cc4',
        'email_bcc',
        'email_subject',
        'email_body',
        'email_send_status',
        'send_times_try',
        'created_date',
        'updated_date',
    ];

    protected $casts = [
        'created_date' => 'datetime',
        'updated_date' => 'datetime',
        'email_send_status' => 'integer',
        'send_times_try' => 'integer',
    ];
}
