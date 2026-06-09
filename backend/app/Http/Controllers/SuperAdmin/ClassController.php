<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ClassImport;
use App\Models\UploadHistory;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    /**
     * Display a listing of classes.
     */
    public function index(): View
    {
        $classes = SchoolClass::with('school')->paginate(20);
        return view('superadmin.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new class.
     */
    public function create(): View
    {
        // Assuming a list of schools is needed for the dropdown
        $schools = \App\Models\School::pluck('name', 'id');
        return view('superadmin.classes.create', compact('schools'));
    }

    /**
     * Store a newly created class.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code',
            'class_teacher_id' => 'nullable|exists:users,id',
        ]);
        SchoolClass::create($validated);
        return redirect()->route('super.classes.index')->with('success', 'Class created successfully.');
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit(SchoolClass $class): View
    {
        $schools = \App\Models\School::pluck('name', 'id');
        return view('superadmin.classes.edit', compact('class', 'schools'));
    }

    /**
     * Update the specified class.
     */
    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $validated = $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code,' . $class->id,
            'class_teacher_id' => 'nullable|exists:users,id',
        ]);
        $class->update($validated);
        return redirect()->route('super.classes.index')->with('success', 'Class updated successfully.');
    }

    /**
     * Remove the specified class.
     */
    public function destroy(SchoolClass $class): RedirectResponse
    {
        $class->delete();
        return redirect()->route('super.classes.index')->with('success', 'Class deleted successfully.');
    }

    /**
     * Download CSV template for classes.
     */
    public function downloadTemplate(): \Illuminate\Http\Response
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="classes_template.csv"',
        ];
        $columns = ['school_id','name','code','class_teacher_id'];
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Handle bulk upload of classes via CSV or XLSX.
     */
    public function bulkUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx',
        ]);

        $user = Auth::user();
        $upload = UploadHistory::create([
            'user_id' => $user->id,
            'type' => 'class',
            'original_file_name' => $request->file('file')->getClientOriginalName(),
            'status' => 'processing',
        ]);

        try {
            Excel::import(new ClassImport($upload->id), $request->file('file'));
            $upload->update(['status' => 'completed']);
            return back()->with('success', 'Class bulk upload completed.');
        } catch (\Exception $e) {
            $upload->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
            return back()->with('error', 'Bulk upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified class.
     */
    public function show(SchoolClass $class): View
    {
        return view('superadmin.classes.show', compact('class'));
    }

}
?>
