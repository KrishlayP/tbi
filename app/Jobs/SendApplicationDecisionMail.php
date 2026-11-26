<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Part\TextPart;

class SendApplicationDecisionMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public array $mailData,
        public string $decision,
        public string $reference,
        public ?string $company = null
    ) {
        $this->onQueue('mail');
    }

    public function handle(): void
    {
        $body = $this->decision === 'approved'
            ? $this->approvalBody()
            : $this->rejectionBody();

        Mail::send('auth.mail', ['token' => Str::random(60)], function ($message) use ($body): void {
            $message->to((string) $this->mailData['email_to']);
            if ($bcc = $this->bccRecipients()) {
                $message->bcc($bcc);
            }
            $message->subject((string) $this->mailData['email_subject']);
            $message->setBody(new TextPart($body));
        });
    }

    private function bccRecipients(): array
    {
        return collect([
            config('mail.operations_bcc'),
            $this->decision === 'rejected' ? ($this->mailData['email_cc2'] ?? null) : null,
        ])->filter()->unique()->values()->all();
    }

    private function approvalBody(): string
    {
        return <<<TEXT
Dear {$this->mailData['name_to']},

We are pleased to inform you that your application {$this->reference} for {$this->company} has been accepted.

Please upload the documents required for further processing by signing in to the incubation portal.

Warm Regards,
Team SIIC
TEXT;
    }

    private function rejectionBody(): string
    {
        return <<<TEXT
Dear Startup,

Thank you for applying for the Incubation Program at SIIC, IIT Kanpur. The evaluation committee appreciated your effort, but your application {$this->reference} did not match the current program expectations.

We wish you the very best in your future endeavours.

Kind Regards,
Team SIIC
TEXT;
    }
}
