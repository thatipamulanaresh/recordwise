<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks and truncate students table to avoid duplicate entries
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('students')->truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

        Student::updateOrCreate(
            ['unique_id' => 'DIST01-SCH01-2026-0001'],
            [
                'school_id'     => 1,
                'full_name'     => 'Rohan Sharma',
                'date_of_birth' => '2005-04-12',
                'gender'        => 'male',
                'class_grade'   => '10',
                'section'       => 'A',
                'guardian_name' => 'Anil Sharma',
                'guardian_phone'=> '9876543210',
                'is_active'     => 1,
                'created_by'    => 1,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ]
        );

        Student::updateOrCreate(
            ['unique_id' => 'DIST01-SCH01-2026-0002'],
            [
                'school_id'     => 1,
                'full_name'     => 'Anita Patel',
                'date_of_birth' => '2006-08-23',
                'gender'        => 'female',
                'class_grade'   => '9',
                'section'       => 'B',
                'guardian_name'=> 'Raj Patel',
                'guardian_phone'=> '9123456789',
                'is_active'    => 1,
                'created_by'   => 1,
                'created_at'   => Carbon::now(),
                'updated_at'   => Carbon::now(),
            ]
        );
    }
}
