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
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        $user = auth()->user();
        $districtId = $user->district_id;

        if (!$districtId) {
            $district = District::first();
            $districtId = $district ? $district->id : null;
        } else {
            $district = $user->district;
        }

        if (!$districtId) {
            abort(404, 'District not found.');
        }

        $selectedSchoolId = $request->input('school_id');
        $schoolName = 'All Schools';

        if ($selectedSchoolId) {
            $school = School::where('id', $selectedSchoolId)->where('district_id', $districtId)->first();
            if ($school) {
                $schoolName = $school->name;
            } else {
                $selectedSchoolId = null;
            }
        }

        $studentQuery = Student::whereHas('school', function ($q) use ($districtId) {
            $q->where('district_id', $districtId);
        });

        if ($selectedSchoolId) {
            $studentQuery->where('school_id', $selectedSchoolId);
        }

        $totalStudents = $studentQuery->count();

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

        $attendanceQuery = AcademicRecord::whereHas('student', function ($q) use ($districtId, $selectedSchoolId) {
            $q->whereHas('school', fn($s) => $s->where('district_id', $districtId));
            if ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            }
        });

        $avgAttendance = round($attendanceQuery->selectRaw('AVG(attendance_days / total_school_days * 100) as avg')->value('avg') ?? 0.0, 1);

        $totalMarksCount = (clone $attendanceQuery)->count();
        $passedMarksCount = (clone $attendanceQuery)->whereRaw('marks_scored >= marks_total * 0.35')->count();
        $passRate = $totalMarksCount > 0 ? round(($passedMarksCount / $totalMarksCount) * 100, 1) : 0.0;

        // Health Records Query
        $healthQuery = HealthRecord::whereHas('student', function ($q) use ($districtId, $selectedSchoolId) {
            $q->whereHas('school', fn($s) => $s->where('district_id', $districtId));
            if ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            }
        });

        $totalHealthRecords = $healthQuery->count();

        $malnutritionCount = HealthRecord::whereHas('student', function ($q) use ($districtId, $selectedSchoolId) {
            $q->whereHas('school', fn($s) => $s->where('district_id', $districtId))
              ->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= 15');
            if ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            }
        })->where('bmi', '<', 18.5)->count();

        $obesityCount = (clone $healthQuery)->where('bmi', '>=', 30)->count();

        $visionIssues = (clone $healthQuery)->where(function ($q) {
            $q->where('vision_left', '!=', '6/6')
              ->orWhere('vision_right', '!=', '6/6');
        })->count();

        $hearingIssues = (clone $healthQuery)->where(function ($q) {
            $q->where('hearing_left', '!=', 'normal')
              ->orWhere('hearing_right', '!=', 'normal');
        })->count();

        $dentalIssues = (clone $healthQuery)->whereIn('dental_status', ['cavities', 'referred'])->count();

        $healthStats = [
            'malnutrition_pct' => $totalHealthRecords > 0 ? round(($malnutritionCount / $totalHealthRecords) * 100, 1) : 0.0,
            'obesity_pct' => $totalHealthRecords > 0 ? round(($obesityCount / $totalHealthRecords) * 100, 1) : 0.0,
            'vision_pct' => $totalHealthRecords > 0 ? round(($visionIssues / $totalHealthRecords) * 100, 1) : 0.0,
            'hearing_pct' => $totalHealthRecords > 0 ? round(($hearingIssues / $totalHealthRecords) * 100, 1) : 0.0,
            'dental_pct' => $totalHealthRecords > 0 ? round(($dentalIssues / $totalHealthRecords) * 100, 1) : 0.0,
        ];

        $pdf = Pdf::loadView('pdf.officer_analytics', compact(
            'district',
            'schoolName',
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
            'healthStats'
        ))->setPaper('a4', 'portrait')
          ->setOption('isHtml5ParserEnabled', true)
          ->setOption('isRemoteEnabled', false);

        $filename = "district_analytics_" . date('Y-m-d') . ".pdf";
        return $pdf->stream($filename);
    }
    /**
    * Export data as CSV.
    */
    public function exportCsv(Request $request)
    {
        $user = auth()->user();
        $districtId = $user->district_id;
        if (!$districtId) {
            $district = District::first();
            $districtId = $district ? $district->id : null;
        }
        $selectedSchoolId = $request->input('school_id');
        $studentQuery = Student::whereHas('school', fn($q) => $q->where('district_id', $districtId));
        if ($selectedSchoolId) {
            $studentQuery->where('school_id', $selectedSchoolId);
        }
        $students = $studentQuery->with(['healthRecords', 'academicRecords', 'remarks'])->get();
        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Student ID', 'Full Name', 'Class', 'Section', 'Health Records Count', 'Academic Records Count', 'Remarks Count']);
            foreach ($students as $s) {
                fputcsv($file, [
                    $s->unique_id,
                    $s->full_name,
                    $s->class_grade,
                    $s->section,
                    $s->healthRecords->count(),
                    $s->academicRecords->count(),
                    $s->remarks->count(),
                ]);
            }
            fclose($file);
        };
        $filename = "students_export_" . date('Y-m-d') . ".csv";
        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
}
