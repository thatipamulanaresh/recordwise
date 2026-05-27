<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('schools')->insert([
            ['name' => 'Delhi Public School', 'district_id' => 1, 'address' => 'Delhi, India', 'type' => 'private'],
            ['name' => 'Cambridge International School', 'district_id' => 2, 'address' => 'Chennai, India', 'type' => 'private'],
            ['name' => 'Maharashtra High School', 'district_id' => 3, 'address' => 'Mumbai, India', 'type' => 'govt'],
            ['name' => 'Karnataka Central School', 'district_id' => 4, 'address' => 'Bengaluru, India', 'type' => 'govt'],
            ['name' => 'Telangana Public School', 'district_id' => 5, 'address' => 'Hyderabad, India', 'type' => 'govt'],
        ]);
    }
}
