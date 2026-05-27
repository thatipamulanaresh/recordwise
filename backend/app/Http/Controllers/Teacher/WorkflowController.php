<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\AcademicRecord;
use App\Models\Remark;
use Illuminate\Support\Facades\View;

class WorkflowController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'role:teacher']);
    }

    /**
     * Show searchable list of students.
     */
    public function index(Request $request)
    {
        $query = Student::query();
        if ($search = $request->input('search')) {
            $query->where('unique_id', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
        }
        if ($class = $request->input('class_grade')) {
            $query->where('class_grade', $class);
        }
        $students = $query->paginate(15);
        $classGrades = Student::select('class_grade')->distinct()->pluck('class_grade');
        return View::make('teacher.index', compact('students', 'classGrades'));
    }

    /**
     * View health summary for a student.
     */
    public function viewHealth($id)
    {
        $student = Student::with('healthRecords')->findOrFail($id);
        return View::make('teacher.health', compact('student'));
    }

    /**
     * Show form to add an academic record.
     */
    public function createAcademic($id)
    {
        $student = Student::findOrFail($id);
        return View::make('teacher.academic_create', compact('student'));
    }

    /**
     * Store new academic record.
     */
    public function storeAcademic(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string',
            'score' => 'required|numeric',
            'max_score' => 'required|numeric',
        ]);
        AcademicRecord::create([
            'student_id' => $id,
            'subject' => $request->input('subject'),
            'score' => $request->input('score'),
            'max_score' => $request->input('max_score'),
        ]);
        return redirect()->route('teacher.students')->with('status', 'Academic record added');
    }

    /**
     * Show form to add a remark.
     */
    public function createRemark($id)
    {
        $student = Student::findOrFail($id);
        return View::make('teacher.remark_create', compact('student'));
    }

    /**
     * Store new remark.
     */
    public function storeRemark(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string',
        ]);
        Remark::create([
            'student_id' => $id,
            'content' => $request->input('content'),
        ]);
        return redirect()->route('teacher.students')->with('status', 'Remark added');
    }
}
?>
