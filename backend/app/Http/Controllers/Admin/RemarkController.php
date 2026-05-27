<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\RemarkAchievement;

class RemarkController extends Controller
{
    public function create($studentId)
    {
        $student = Student::findOrFail($studentId);
        return view('admin.records.remark', compact('student'));
    }

    public function store(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);

        $validated = $request->validate([
            'category' => 'required|in:commendation,discipline,academic,sports,co_curricular',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'date_of_event' => 'required|date|before_or_equal:today',
            'level' => 'nullable|in:school,district,state,national',
        ]);

        $remark = new RemarkAchievement($validated);
        $remark->student_id = $student->id;
        $remark->entered_by = auth()->id();
        $remark->save();

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Remark/achievement entered successfully.');
    }
}
