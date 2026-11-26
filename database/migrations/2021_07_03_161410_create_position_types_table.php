<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_types', function (Blueprint $table) {
            $table->id();
            $table->string('position')->nullable();
            $table->timestamps();
        });

        DB::table('position_types')->insert([
            ['position'=> 'Professor In Charge'],
            ['position' => 'Chief Executive Officer'],
            ['position'=> 'Chief Operating Officer'],
            ['position' => 'Chief Financial Officer'],
            ['position'=> 'Senior Vice President'],
            ['position' => 'Vice President'],
            ['position' => 'Associate Vice President'],
            ['position' => 'Assistant Vice President'],
            ['position' => 'General Manager'],
            ['position' => 'Senior Manager'],
            ['position' => 'Manager'],
            ['position' => 'Deputy Manager'],
            ['position' => 'Assistant Manager'],
            ['position' => 'Consultant'],
            ['position' => 'Executive'],
            ['position' => 'YPP Fellow'],
            ['position' => 'Associate'],
            ['position' => 'Trainee'],
            ['position' => 'Intern'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('position_types');
    }
}
