<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class IndiaStateSeeder extends Seeder
{
    public function run()
    {
        $states = [
            'Andhra Pradesh',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jharkhand',
            'Karnataka',
            'Kerala',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tamil Nadu',
            'Telangana',
            'Tripura',
            'Uttar Pradesh',
            'Uttarakhand',
            'West Bengal',
        ];

        foreach ($states as $state) {
            DB::table('states')->insert([
                'name' => $state,
                'country_id' => 1,
                // Assuming 'India' has an ID of 1 in the 'countries' table
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
