<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('assign_to_position')->nullable();
            $table->timestamps();
        });
        DB::table('departments')->insert([
            ['department' => 'AI / ML'],
            ['department' => 'GREENTECH / CLEANTECH / SOCIALTECH / MSME'],
            ['department' => 'MEDTECH / BIOTECH / AGRITECH'],
            ['department' => 'IOT / ELECTRICAL & ELECTRONICS / MANUFACTURING'],
            ['department' => 'DEFENCE'],
            ['department' => 'CORPORATE SOCIAL RESPONSIBILTIES'],
            ['department' => 'PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT'],
            ['department' => 'FINANCE & ACCOUNTS'],
            ['department' => 'LEGAL & SECRETARIAL'],
            ['department' => 'HUMAN RESOURCE'],
            ['department' => 'MEDIA & COMMUNICATION'],
            ['department' => 'ADMINISTRATION'],
            ['department' => 'IT & SOFTWARE'],
            ['department' => 'CONSULTANCY PROJECTS'],
            ['department' => 'CYBER SECURITY / FINTECH'],
            ['department' => 'INVESTMENT'],
            ['department' => 'BUSINESS DEVELOPMENT'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('departments');
    }
}
