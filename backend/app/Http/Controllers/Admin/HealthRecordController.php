<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\HealthRecord;

class HealthRecordController extends Controller
{
    public function create($studentId)
    {
        $student = Student::findOrFail($studentId);
        return view('admin.records.health', compact('student'));
    }

    public function store(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);

        $validated = $request->validate([
            'hospital_visit_date' => 'required|date|before_or_equal:today',
            'height_cm' => 'nullable|numeric|min:50|max:250',
            'weight_kg' => 'nullable|numeric|min:5|max:200',
            'vision_left' => 'nullable|in:6/6,6/9,6/12,6/18,6/24,6/36,6/60,impaired',
            'vision_right' => 'nullable|in:6/6,6/9,6/12,6/18,6/24,6/36,6/60,impaired',
            'hearing_left' => 'nullable|in:normal,mild_loss,moderate_loss,severe_loss',
            'hearing_right' => 'nullable|in:normal,mild_loss,moderate_loss,severe_loss',
            'dental_status' => 'nullable|in:healthy,cavities,treated,referred',
            'blood_group' => 'nullable|string|max:5',
            'medical_notes' => 'nullable|string',
        ]);

        $record = new HealthRecord($validated);
        $record->student_id = $student->id;
        $record->entered_by = auth()->id();
        $record->save();

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Health record entered successfully.');
    }
}
