<?php

namespace App\Actions\Incubation;

use App\Models\IncubationProcess;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RejectApplication
{
    public function execute(int $processId, ?string $rejectedBy, string $reason): IncubationProcess
    {
        return DB::transaction(function () use ($processId, $rejectedBy, $reason): IncubationProcess {
            $process = IncubationProcess::query()
                ->with(['startup.cofounders'])
                ->lockForUpdate()
                ->findOrFail($processId);

            $process->update([
                'application_status' => 2,
                'l3_id' => $rejectedBy,
                'l3_action' => 2,
                'reason_for_rejection' => $reason,
            ]);

            $process->startup->update([
                'status' => 'Rejected',
                'domain' => $this->lastDepartment($process->department),
            ]);

            $founderEmails = $process->startup->cofounders
                ->pluck('email')
                ->filter()
                ->unique();

            User::query()->whereIn('email', $founderEmails)->update(['status' => 'Inactive']);

            return $process->refresh()->load('startup');
        });
    }

    private function lastDepartment(?string $departments): ?string
    {
        if ($departments === null) {
            return null;
        }

        return collect(explode(',', $departments))
            ->map(fn (string $department): string => trim($department))
            ->filter()
            ->last();
    }
}
