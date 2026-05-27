<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('districts')->insert([
            ['name' => 'Nagpur District', 'state' => 'Maharashtra'],
            ['name' => 'Bangalore Urban', 'state' => 'Karnataka'],
            ['name' => 'Chennai District', 'state' => 'Tamil Nadu'],
            ['name' => 'Kolkata District', 'state' => 'West Bengal'],
            ['name' => 'Delhi District', 'state' => 'Delhi'],
        ]);
    }
}
