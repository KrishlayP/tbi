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
        Schema::create('star_of_the_month', function (Blueprint $table) {
            $table->id();
            $table->string('employee');
            $table->foreignId('department')->nullable()->constrained('departments')->onDelete('set null');
            $table->string('nominated_by');
            $table->string('nominated_month');
            $table->string('nominated_category');
            $table->text('nominated_reason');
            $table->string('status')->nullable();
            $table->text('user_contribution');
            $table->string('upload')->nullable();
            // Add other fields as needed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('star_of_the_month');
    }
};
