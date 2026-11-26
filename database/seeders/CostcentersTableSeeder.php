<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CostcentersTableSeeder extends Seeder
{
    // Define the data to be seeded
    private $costCenters = [
        ['name' => 'Advanced ESDP', 'department_id' => 1],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'BIG', 'department_id' => 2],
        ['name' => 'BIRAC SEED FUND', 'department_id' => 2],
        ['name' => 'C3IHUB', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        ['name' => 'Advanced MDP', 'department_id' => 2],
        // Add more cost centers as needed
    ];

    public function run()
    {
        // Insert the data into the costcenters table using a foreach loop
        foreach ($this->costCenters as $costCenter) {
            DB::table('costcenters')->insert([
                'cost_center_name' => $costCenter['name'],
                'department_id' => $costCenter['department_id'],
                'active_status' => 1,
                // Set the default active_status value
                'created_at' => now(),
                // Set the creation timestamp
                'updated_at' => now(),
                // Set the update timestamp
            ]);
        }
    }
}

