<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mous', function (Blueprint $table) {
            $table->id();
            $table->string('mou_ref_no')->nullable();
            $table->string('global_no')->nullable();
            $table->string('company_name')->nullable();
            $table->string('agreement_status')->nullable();
            $table->date('agreement_start_date')->nullable();
            $table->date('agreement_end_date')->nullable();
            $table->string('agreement_executed_with')->nullable();
            $table->string('mou_remark')->nullable();
            $table->integer('remark_counter')->nullable();
            $table->string('upload_mou')->nullable();
            $table->integer('upload_mou_counter')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mous');
    }
};
