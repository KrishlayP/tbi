<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leave_type', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('short_code')->nullable();
            $table->integer('active_status')->nullable(); // Make it nullable
            $table->timestamps();
        });

        // You can insert sample leave type data here if needed
        // DB::table('leave_type')->insert([
        //     ['name' => 'Sick Leave', 'active_status' => 1],
        //     ['name' => 'Casual Leave', 'active_status' => 1],
        //     ['name' => 'Work From Home', 'active_status' => 1],
        //     ['name' => 'Restricted Leave', 'active_status' => 1],
        //     ['short_code' => 'SL', 'active_status' => 1],
        //     ['short_code' => 'CL', 'active_status' => 1],
        //     ['short_code' => 'WFH', 'active_status' => 1],
        //     ['short_code' => 'RL', 'active_status' => 1],
        // ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_type');
    }
};
