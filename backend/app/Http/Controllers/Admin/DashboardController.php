<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\HealthRecord;
use App\Models\AcademicRecord;
use App\Models\RemarkAchievement;
use Illuminate\Support\Facades\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'role:school_admin,admin,teacher,health_partner']);
    }

    /**
     * Show the admin dashboard with summary statistics.
     */
    public function index()
    {
        $totalStudents = Student::count();
        $totalHealth = HealthRecord::count();
        $totalAcademic = AcademicRecord::count();
        $totalRemarks = RemarkAchievement::count();
        // Example calculations for percentages and recent counts
        $healthCompletePct = $totalStudents ? round(($totalHealth / $totalStudents) * 100) : 0;
        $healthEntriesThisMonth = HealthRecord::whereMonth('created_at', now()->month)->count();
        $pendingCompletionsCount = Student::whereDoesntHave('healthRecords')->orWhereDoesntHave('academicRecords')->count();
        $academicEntriesThisMonth = AcademicRecord::whereMonth('created_at', now()->month)->count();
        $classGrades = Student::select('class_grade')->distinct()->pluck('class_grade');
        
        $query = Student::withCount(['healthRecords', 'academicRecords', 'remarks']);

        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('unique_id', 'like', "%{$search}%");
            });
        }

        if (request()->filled('class_grade')) {
            $query->where('class_grade', request('class_grade'));
        }

        $students = $query->paginate(15)->withQueryString();
        return View::make('admin.dashboard', compact(
            'totalStudents',
            'totalHealth',
            'totalAcademic',
            'totalRemarks',
            'healthCompletePct',
            'healthEntriesThisMonth',
            'pendingCompletionsCount',
            'academicEntriesThisMonth',
            'classGrades',
            'students'
        ));
    }
}
?>
