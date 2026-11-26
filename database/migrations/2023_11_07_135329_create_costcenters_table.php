<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('costcenters', function (Blueprint $table) {
            // Table ID
            $table->id();
            // Cost Center Name
            $table->string('cost_center_name')->nullable();
            // Department ID (Foreign Key)
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            // Remark
            $table->text('remark')->nullable();
            // Active Status (1 for active, 0 for inactive)
            $table->tinyInteger('active_status')->default(1);
            // Timestamps (created_at and updated_at)
            $table->timestamps();
            // Index on cost_center_name (optional)
            $table->index('cost_center_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('costcenters');
    }
};
