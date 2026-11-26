<?php

namespace App\Services\Incubation;

use App\Jobs\SendApplicationDecisionMail;
use Illuminate\Support\Facades\DB;

class ApplicationDecisionNotifier
{
    public function queue(
        array $mailData,
        string $decision,
        string $reference,
        ?string $company = null
    ): void {
        DB::table('mail_data')->insert($mailData);

        SendApplicationDecisionMail::dispatch(
            $mailData,
            $decision,
            $reference,
            $company
        );
    }
}
