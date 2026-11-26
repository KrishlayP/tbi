<?php

namespace App\Actions\Incubation;

use App\Models\IncubationProcess;
use Illuminate\Support\Facades\DB;

class ApproveApplication
{
    public function execute(int $processId, ?string $approvedBy): IncubationProcess
    {
        return DB::transaction(function () use ($processId, $approvedBy): IncubationProcess {
            $process = IncubationProcess::query()->lockForUpdate()->findOrFail($processId);

            $process->update([
                'application_status' => 1,
                'l3_id' => $approvedBy,
                'l3_action' => 1,
            ]);

            return $process->refresh()->load('startup');
        });
    }
}
