<?php

namespace App\Services;

use App\Models\School;
use App\Models\Student;

class UniqueIdService
{
    public function generate(School $school, Student $student): string
    {
        // District code: first 3 letters of district name, uppercase
        $districtCode = strtoupper(substr($school->district->name, 0, 3));

        // School code: first 3 letters of school name + 2-digit school ID
        $schoolCode   = strtoupper(substr($school->name, 0, 3))
                      . str_pad($school->id, 2, '0', STR_PAD_LEFT);

        // Year: current 4-digit year
        $year = date('Y');

        // Sequence: count of students at this school this year + 1
        $count = Student::withoutGlobalScopes()
                        ->where('school_id', $school->id)
                        ->whereYear('created_at', $year)
                        ->count() + 1;
        $seq = str_pad($count, 4, '0', STR_PAD_LEFT);

        $uid = "{$districtCode}-{$schoolCode}-{$year}-{$seq}";

        // Guarantee uniqueness — retry with incremented seq if collision
        while (Student::withoutGlobalScopes()->where('unique_id', $uid)->exists()) {
            $count++;
            $seq = str_pad($count, 4, '0', STR_PAD_LEFT);
            $uid = "{$districtCode}-{$schoolCode}-{$year}-{$seq}";
        }

        return $uid;
    }
}
