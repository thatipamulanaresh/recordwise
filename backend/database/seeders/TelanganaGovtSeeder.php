<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;

class TelanganaGovtSeeder extends Seeder
{
    public function run()
    {
        // ── 1. Ensure Telangana district exists ──────────────────────────────
        $districtId = DB::table('districts')->insertGetId([
            'name'       => 'Hyderabad',
            'state'      => 'Telangana',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── 2. Standard TS Govt Subjects ────────────────────────────────────
        $subjects = [
            ['name' => 'Telugu (First Language)',  'code' => 'TEL',  'is_custom' => false],
            ['name' => 'Hindi (Second Language)',  'code' => 'HIN',  'is_custom' => false],
            ['name' => 'English (Third Language)', 'code' => 'ENG',  'is_custom' => false],
            ['name' => 'Mathematics',              'code' => 'MATH', 'is_custom' => false],
            ['name' => 'General Science',          'code' => 'GEN',  'is_custom' => false],
            ['name' => 'Physical Science',         'code' => 'PHY',  'is_custom' => false],
            ['name' => 'Biological Science',       'code' => 'BIO',  'is_custom' => false],
            ['name' => 'Social Studies',           'code' => 'SOC',  'is_custom' => false],
        ];

        foreach ($subjects as $s) {
            Subject::firstOrCreate(['code' => $s['code']], $s);
        }

        // ── 3. TS Govt Example Schools ──────────────────────────────────────
        $schools = [
            [
                'district_id'    => $districtId,
                'name'           => 'ZPHS Boys, Nampally',
                'type'           => 'govt',
                'address'        => 'Nampally, Hyderabad, Telangana',
                'principal_name' => 'Sri K. Venkat Rao',
                'phone'          => '040-12345678',
            ],
            [
                'district_id'    => $districtId,
                'name'           => 'TS Model School, Medchal',
                'type'           => 'govt',
                'address'        => 'Medchal, Telangana',
                'principal_name' => 'Smt N. Sunitha',
                'phone'          => '040-87654321',
            ],
            [
                'district_id'    => $districtId,
                'name'           => 'MPPS Primary, Uppal',
                'type'           => 'govt',
                'address'        => 'Uppal, Hyderabad, Telangana',
                'principal_name' => 'Sri M. Ramesh',
                'phone'          => '040-11223344',
            ],
        ];

        foreach ($schools as $schoolData) {
            $school = School::firstOrCreate(
                ['name' => $schoolData['name'], 'district_id' => $schoolData['district_id']],
                $schoolData
            );

            // ── 4. Classes 1–10 with unique codes per school ─────────────────
            for ($i = 1; $i <= 10; $i++) {
                $code  = "S{$school->id}_C{$i}";
                $class = SchoolClass::firstOrCreate(
                    ['school_id' => $school->id, 'code' => $code],
                    ['name' => "Class {$i}"]
                );

                // ── 5. Two sections per class (Telugu & English medium) ───────
                Section::firstOrCreate(['class_id' => $class->id, 'name' => 'Telugu Medium (A)']);
                Section::firstOrCreate(['class_id' => $class->id, 'name' => 'English Medium (B)']);
            }
        }
    }
}
