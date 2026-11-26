<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StartupDocument extends Model
{
    use HasFactory;

    protected $table = 'startup_documents';

    public $timestamps = true; // Your schema uses timestamps

    protected $fillable = [
        'startup_id',
        'one_pager',
        'pitch_deck',
        'additional_info_file',
        'incubated_noc',
        'declaration_of_non_disqualification',
        'annexure2_draft_board_resolution',
        'project_details',
        'draft_incubation_agreement',
        'article_of_association',
        'memorandum_of_association',
        'certificate_of_incorporation',
        'mgt_field_form_under_roc',
        'kyc_of_directors',
        'inc_form',
        'mom',
        'incubation_agreement',
        'declaration_paid_up',
        'incubation_certificate',
        'IEC_MoM',
        'attribute4',
        'attribute5'
    ];
}
