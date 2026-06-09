<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Http\Requests\StoreSchoolRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Imports\SchoolImport;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\UploadHistory;
use Illuminate\Support\Facades\Auth;

class SchoolController extends Controller
{
    /**
     * Display a listing of schools.
     */
    public function index(): View
    {
        $schools = School::all();
        return view('superadmin.schools.index', compact('schools'));
    }

    /**
     * Show the form for creating a new school.
     */
    public function create(): View
    {
        return view('superadmin.schools.create');
    }

    /**
     * Store a newly created school.
     */
    public function store(StoreSchoolRequest $request): RedirectResponse
    {
        School::create($request->validated());
        return redirect()->route('super.schools.index')->with('success', 'School created successfully.');
    }

    /**
     * Show the form for editing the specified school.
     */
    public function edit(School $school): View
    {
        return view('superadmin.schools.edit', compact('school'));
    }

    /**
     * Update the specified school.
     */
    public function update(StoreSchoolRequest $request, School $school): RedirectResponse
    {
        $school->update($request->validated());
        return redirect()->route('super.schools.index')->with('success', 'School updated successfully.');
    }

    /**
     * Remove the specified school.
     */
    public function destroy(School $school): RedirectResponse
    {
        $school->delete();
        return redirect()->route('super.schools.index')->with('success', 'School deleted successfully.');
    }

    /**
     * Download sample CSV template for schools.
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="schools_template.csv"',
        ];
        $columns = ['name','code','address','principal_name','phone'];
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Handle bulk upload of schools via CSV or XLSX.
     */
    public function bulkUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx',
        ]);

        $user = Auth::user();
        // Record upload history (optional)
        $upload = UploadHistory::create([
            'user_id' => $user->id,
            'type' => 'school',
            'original_file_name' => $request->file('file')->getClientOriginalName(),
            'status' => 'processing',
        ]);

        try {
            // Synchronous import so the UI gets immediate feedback
            Excel::import(new SchoolImport($upload->id), $request->file('file'));
            $upload->update(['status' => 'completed']);
            return back()->with('success', 'School bulk upload completed.');
        } catch (\Exception $e) {
            $upload->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
            return back()->with('error', 'Bulk upload failed: ' . $e->getMessage());
        }
    }
}
?>
