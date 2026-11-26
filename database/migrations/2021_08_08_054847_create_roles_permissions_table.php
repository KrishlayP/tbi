<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolesPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roles_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('permissions_name')->nullable();
            $table->timestamps();
        });

        DB::table('roles_permissions')->insert(
            [
                ['permissions_name' => 'Super Admin'],
                ['permissions_name' => 'Admin'],
                ['permissions_name' => 'HR Manager'],
                ['permissions_name' => 'Recruiter'],
                ['permissions_name' => 'Approver and Manager'],
                ['permissions_name' => 'Employee'],
                ['permissions_name' => 'Finance Manager'],
                ['permissions_name' => 'Training and Development Manager'],
                ['permissions_name' => 'Normal User'],
                ['permissions_name' => 'Legal and Compliance Officer'],
                ['permissions_name' => 'Facility Manager'],
                ['permissions_name' => 'Administrator'],
            ],
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('roles_permissions');
    }
}
