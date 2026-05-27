<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\District;
use App\Models\School;
use App\Models\Student;
use App\Models\HealthRecord;
use App\Models\AcademicRecord;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $districtId = $user->district_id;

        if (!$districtId) {
            // Fallback for super_admin or unassigned users
            $district = District::first();
            $districtId = $district ? $district->id : null;
        } else {
            $district = $user->district;
        }

        if (!$districtId) {
            return back()->withErrors(['district' => 'No district found in system.']);
        }

        $schools = School::where('district_id', $districtId)->orderBy('name')->get();
        $selectedSchoolId = $request->input('school_id');

        // Verify selected school belongs to the officer's district
        if ($selectedSchoolId) {
            $schoolCheck = School::where('id', $selectedSchoolId)->where('district_id', $districtId)->exists();
            if (!$schoolCheck) {
                $selectedSchoolId = null;
            }
        }

        // --- QUERY BUILDER UTILITIES SCOPED SAFELY ---
        // We strictly query without selecting personal identifiable information (PII) like names, dob, or guardians.
        $studentQuery = Student::whereHas('school', function ($q) use ($districtId) {
            $q->where('district_id', $districtId);
        });

        if ($selectedSchoolId) {
            $studentQuery->where('school_id', $selectedSchoolId);
        }

        // 1. Total Students
        $totalStudents = $studentQuery->count();

        // 2. Govt vs Private count
        $govtCount = School::where('district_id', $districtId)
            ->where('type', 'govt')
            ->when($selectedSchoolId, fn($q) => $q->where('id', $selectedSchoolId))
            ->withCount('students')
            ->get()
            ->sum('students_count');

        $privateCount = School::where('district_id', $districtId)
            ->where('type', 'private')
            ->when($selectedSchoolId, fn($q) => $q->where('id', $selectedSchoolId))
            ->withCount('students')
            ->get()
            ->sum('students_count');

        // 3. Gender ratio
        $genderSelect = (clone $studentQuery)
            ->select('gender', DB::raw('COUNT(*) as count'))
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        $genderRatio = [
            'male' => $genderSelect['male'] ?? 0,
            'female' => $genderSelect['female'] ?? 0,
            'other' => $genderSelect['other'] ?? 0,
        ];

        // 4. Avg Attendance
        $attendanceQuery = AcademicRecord::whereHas('student', function ($q) use ($districtId, $selectedSchoolId) {
            $q->whereHas('school', fn($s) => $s->where('district_id', $districtId));
            if ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            }
        });

        $avgAttendance = round($attendanceQuery->selectRaw('AVG(attendance_days / total_school_days * 100) as avg')->value('avg') ?? 0.0, 1);

        // 5. Pass Rate
        $totalMarksCount = (clone $attendanceQuery)->count();
        $passedMarksCount = (clone $attendanceQuery)->whereRaw('marks_scored >= marks_total * 0.35')->count();
        $passRate = $totalMarksCount > 0 ? round(($passedMarksCount / $totalMarksCount) * 100, 1) : 0.0;

        // --- HEALTH ANALYTICS ---
        $healthQuery = HealthRecord::whereHas('student', function ($q) use ($districtId, $selectedSchoolId) {
            $q->whereHas('school', fn($s) => $s->where('district_id', $districtId));
            if ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            }
        });

        $totalHealthRecords = $healthQuery->count();

        // malnutrition count: bmi < 18.5 (and age >= 15)
        $malnutritionCount = HealthRecord::whereHas('student', function ($q) use ($districtId, $selectedSchoolId) {
            $q->whereHas('school', fn($s) => $s->where('district_id', $districtId))
              ->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= 15');
            if ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            }
        })->where('bmi', '<', 18.5)->count();

        // obesity count: bmi >= 30
        $obesityCount = (clone $healthQuery)->where('bmi', '>=', 30)->count();

        // vision issues: left != 6/6 or right != 6/6
        $visionIssues = (clone $healthQuery)->where(function ($q) {
            $q->where('vision_left', '!=', '6/6')
              ->orWhere('vision_right', '!=', '6/6');
        })->count();

        // hearing issues: left or right != normal
        $hearingIssues = (clone $healthQuery)->where(function ($q) {
            $q->where('hearing_left', '!=', 'normal')
              ->orWhere('hearing_right', '!=', 'normal');
        })->count();

        // dental issues: cavities, referred
        $dentalIssues = (clone $healthQuery)->whereIn('dental_status', ['cavities', 'referred'])->count();

        // Health Indicators as percentage of total checked students
        $healthStats = [
            'malnutrition_pct' => $totalHealthRecords > 0 ? round(($malnutritionCount / $totalHealthRecords) * 100, 1) : 0.0,
            'obesity_pct' => $totalHealthRecords > 0 ? round(($obesityCount / $totalHealthRecords) * 100, 1) : 0.0,
            'vision_pct' => $totalHealthRecords > 0 ? round(($visionIssues / $totalHealthRecords) * 100, 1) : 0.0,
            'hearing_pct' => $totalHealthRecords > 0 ? round(($hearingIssues / $totalHealthRecords) * 100, 1) : 0.0,
            'dental_pct' => $totalHealthRecords > 0 ? round(($dentalIssues / $totalHealthRecords) * 100, 1) : 0.0,
        ];

        // --- SCHOOL-WISE STUDENT COUNT CHART DATA ---
        $schoolChartData = School::where('district_id', $districtId)
            ->withCount('students')
            ->orderBy('name')
            ->get()
            ->pluck('students_count', 'name')
            ->toArray();

        return view('officer.dashboard', compact(
            'district',
            'schools',
            'selectedSchoolId',
            'totalStudents',
            'govtCount',
            'privateCount',
            'genderRatio',
            'avgAttendance',
            'passRate',
            'malnutritionCount',
            'obesityCount',
            'visionIssues',
            'hearingIssues',
            'dentalIssues',
            'totalHealthRecords',
            'healthStats',
            'schoolChartData'
        ));
    }
}
