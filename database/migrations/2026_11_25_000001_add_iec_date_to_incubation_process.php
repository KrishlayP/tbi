<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incubation_process', function (Blueprint $table) {
            $table->date('iec_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('incubation_process', function (Blueprint $table) {
            $table->dropColumn('iec_date');
        });
    }
};
