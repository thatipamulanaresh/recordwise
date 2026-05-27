<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class ProfileController extends Controller
{
    public function show()
    {
        $uniqueId = session('student_unique_id');
        
        $student = Student::withoutGlobalScopes()
            ->with(['school.district', 'healthRecords.enteredBy', 'academicRecords.enteredBy', 'remarks.enteredBy'])
            ->where('unique_id', $uniqueId)
            ->firstOrFail();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($student);
        }

        return view('student.profile', compact('student'));
    }
}
