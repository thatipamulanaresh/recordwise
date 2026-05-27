<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\AcademicRecord;

class AcademicRecordController extends Controller
{
    public function create($studentId)
    {
        $student = Student::findOrFail($studentId);
        return view('admin.records.academic', compact('student'));
    }

    public function store(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);

        $validated = $request->validate([
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'term' => 'required|in:1,2,3',
            'subject' => 'required|string|max:60',
            'marks_scored' => 'required|numeric|min:0',
            'marks_total' => 'required|numeric|min:1',
            'attendance_days' => 'nullable|integer|min:0',
            'total_school_days' => 'nullable|integer|min:0',
            'teacher_comment' => 'nullable|string',
        ]);

        if ($validated['marks_scored'] > $validated['marks_total']) {
            return back()->withErrors(['marks_scored' => 'Marks scored cannot exceed total marks.'])->withInput();
        }

        if ($request->filled('attendance_days') && $request->filled('total_school_days')) {
            if ($validated['attendance_days'] > $validated['total_school_days']) {
                return back()->withErrors(['attendance_days' => 'Attendance days cannot exceed total school days.'])->withInput();
            }
        }

        // Composite Unique Key check manually
        $exists = AcademicRecord::where('student_id', $student->id)
            ->where('academic_year', $validated['academic_year'])
            ->where('term', $validated['term'])
            ->where('subject', $validated['subject'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'subject' => 'A record for this subject already exists for the same term and academic year.'
            ])->withInput();
        }

        $record = new AcademicRecord($validated);
        $record->student_id = $student->id;
        $record->entered_by = auth()->id();
        $record->save();

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Academic record entered successfully.');
    }
}
