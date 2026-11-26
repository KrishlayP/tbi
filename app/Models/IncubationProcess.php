<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncubationProcess extends Model
{
    use HasFactory;

    protected $table = 'incubation_process';

    public $timestamps = true;

    protected $fillable = [
        'startup_id',
        'application_status',
        'incubationManager_id',
        'incubationManager_action',
        'department',
        'portfolioManager_action',
        'portfolioManager_id',
        'assigned_vertical_head_action',
        'assigned_vertical_head_id',
        'unassigned_vertical_status',
        'vertical_switch_status',
        'switched_vertical_head_action',
        'switched_vertical_head_id',
        'reason_for_switch',
        'feedback_status',
        'feedback_override_status',
        'l3_id',
        'l3_action',
        'equity_revenue_sharing',
        'equity_revenue_sharing_action',
        'reason_for_rejection',
        'upload_document_status',
        'eec_status',
        'iec_date',
        'request_document',
        'incubatee_action',
        'document_satisfaction_status',
        'unsatifaction_reason',
        'mom_upload_status',
        'mom_upload',
        'mou_upload_status',
        'mou_upload',
        'l3_final_action',
        'final_l3_id',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function startup()
    {
        return $this->belongsTo(Incubation::class, 'startup_id');
    }

    public function scopeForStartup($query, int $startupId)
    {
        return $query->where('startup_id', $startupId);
    }

    public function scopeAwaitingFinalDecision($query)
    {
        return $query->where(function ($query) {
            $query->whereNull('l3_action')->orWhere('l3_action', 0);
        });
    }
}
