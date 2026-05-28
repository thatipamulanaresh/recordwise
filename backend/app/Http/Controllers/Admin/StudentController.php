<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class StudentController extends Controller
{
    public function __construct()
    {
    }

    /** List students */
    public function index()
    {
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

        if (request()->is('api/*') || request()->wantsJson()) {
            return Response::json($students);
        }

        return view('admin.students.index', compact('students', 'classGrades'));
    }

    /** Show a student */
    public function show($id)
    {
        $student = Student::with(['healthRecords', 'academicRecords', 'remarks'])->findOrFail($id);

        if (request()->is('api/*') || request()->wantsJson()) {
            return Response::json($student);
        }

        return view('admin.students.show', compact('student'));
    }


    /** Show create form (placeholder) */
    public function create()
    {
        return Response::json(['message' => 'Student create form placeholder']);
    }

    /** Store new student */
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'class_grade' => 'required|string|max:10',
            'section' => 'nullable|string|max:5',
            'school_id' => 'required|exists:schools,id',
            // Additional fields as needed
        ]);

        // Generate unique student ID (DIST-SCH-YEAR-####) – simple placeholder using timestamp
        $districtCode = 'DIST'; // placeholder, should be derived from school
        $schoolCode = 'SCH';
        $year = date('Y');
        $seq = str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);
        $data['unique_id'] = "{$districtCode}-{$schoolCode}-{$year}-{$seq}";
        $data['created_by'] = auth()->id();

        $student = Student::create($data);
        return Response::json($student, 201);
    }
}
?>
