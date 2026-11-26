<?php

namespace Tests\Unit;

use App\Actions\Incubation\ApproveApplication;
use App\Actions\Incubation\RejectApplication;
use App\Jobs\SendApplicationDecisionMail;
use App\Services\Incubation\ApplicationDecisionNotifier;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class IncubationActionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('email')->unique();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        Schema::create('incubation_form', function (Blueprint $table): void {
            $table->id();
            $table->string('incubation_ref_no')->nullable();
            $table->string('startup_name')->nullable();
            $table->string('status')->nullable();
            $table->string('domain')->nullable();
        });

        Schema::create('incubation_process', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_id');
            $table->unsignedTinyInteger('application_status')->nullable();
            $table->string('department')->nullable();
            $table->string('l3_id')->nullable();
            $table->unsignedTinyInteger('l3_action')->nullable();
            $table->string('reason_for_rejection')->nullable();
            $table->timestamps();
        });

        Schema::create('incubation_cofounder_details', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('mail_data', function (Blueprint $table): void {
            $table->id();
            $table->string('email_to');
            $table->string('email_subject');
            $table->string('name_to');
            $table->string('email_body')->nullable();
            $table->string('email_send_status')->nullable();
        });

        DB::table('incubation_form')->insert([
            'id' => 10,
            'incubation_ref_no' => 'APP-10',
            'startup_name' => 'Test Startup',
            'status' => 'Under Review',
        ]);

        DB::table('incubation_process')->insert([
            'id' => 20,
            'startup_id' => 10,
            'department' => 'AI, Quantum Technology',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_approve_action_updates_only_the_review_state(): void
    {
        $process = app(ApproveApplication::class)->execute(20, 'pic@example.com');

        $this->assertSame(1, $process->application_status);
        $this->assertSame(1, $process->l3_action);
        $this->assertSame('pic@example.com', $process->l3_id);
        $this->assertSame('Under Review', $process->startup->status);
    }

    public function test_reject_action_updates_application_and_deactivates_all_founders(): void
    {
        DB::table('users')->insert([
            ['email' => 'one@example.com', 'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['email' => 'two@example.com', 'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['email' => 'other@example.com', 'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::table('incubation_cofounder_details')->insert([
            ['startup_id' => 10, 'name' => 'One', 'email' => 'one@example.com', 'created_at' => now(), 'updated_at' => now()],
            ['startup_id' => 10, 'name' => 'Two', 'email' => 'two@example.com', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $process = app(RejectApplication::class)->execute(20, 'PIC-1', 'Outside current mandate');

        $this->assertSame(2, $process->application_status);
        $this->assertSame('Outside current mandate', $process->reason_for_rejection);
        $this->assertSame('Rejected', $process->startup->status);
        $this->assertSame('Quantum Technology', $process->startup->domain);
        $this->assertSame('Inactive', DB::table('users')->where('email', 'one@example.com')->value('status'));
        $this->assertSame('Inactive', DB::table('users')->where('email', 'two@example.com')->value('status'));
        $this->assertSame('Active', DB::table('users')->where('email', 'other@example.com')->value('status'));
    }

    public function test_notifier_records_the_audit_row_and_dispatches_a_mail_job(): void
    {
        Bus::fake();

        $mailData = [
            'email_to' => 'founder@example.com',
            'email_subject' => 'Application accepted',
            'name_to' => 'Founder',
            'email_body' => 'Accepted',
            'email_send_status' => '0',
        ];

        app(ApplicationDecisionNotifier::class)->queue(
            $mailData,
            'approved',
            'APP-10',
            'Test Startup'
        );

        $this->assertDatabaseHas('mail_data', [
            'email_to' => 'founder@example.com',
            'email_subject' => 'Application accepted',
        ]);
        Bus::assertDispatched(SendApplicationDecisionMail::class, function (SendApplicationDecisionMail $job): bool {
            return $job->decision === 'approved'
                && $job->reference === 'APP-10'
                && $job->company === 'Test Startup';
        });
    }
}
