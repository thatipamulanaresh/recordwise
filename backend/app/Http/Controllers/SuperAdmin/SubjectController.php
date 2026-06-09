<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Http\Requests\StoreSubjectRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SubjectImport;
use App\Models\UploadHistory;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    /**
     * Display a listing of subjects.
     */
    public function index(): View
    {
        $subjects = Subject::paginate(20);
        return view('superadmin.subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new subject.
     */
    public function create(): View
    {
        return view('superadmin.subjects.create');
    }

    /**
     * Store a newly created subject.
     */
    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        Subject::create($request->validated());
        return redirect()->route('super.subjects.index')->with('success', 'Subject created successfully.');
    }

    /**
     * Show the form for editing the specified subject.
     */
    public function edit(Subject $subject): View
    {
        return view('superadmin.subjects.edit', compact('subject'));
    }

    /**
     * Update the specified subject.
     */
    public function update(StoreSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());
        return redirect()->route('super.subjects.index')->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified subject.
     */
    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();
        return redirect()->route('super.subjects.index')->with('success', 'Subject deleted successfully.');
    }

    /**
     * Download CSV template for subjects.
     */
    public function downloadTemplate(): \Illuminate\Http\Response
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="subjects_template.csv"',
        ];
        $columns = ['name', 'code', 'description'];
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Handle bulk upload of subjects via CSV or XLSX.
     */
    public function bulkUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx',
        ]);

        $user = Auth::user();
        $upload = UploadHistory::create([
            'user_id' => $user->id,
            'type' => 'subject',
            'original_file_name' => $request->file('file')->getClientOriginalName(),
            'status' => 'processing',
        ]);

        try {
            Excel::import(new SubjectImport($upload->id), $request->file('file'));
            $upload->update(['status' => 'completed']);
            return back()->with('success', 'Subject bulk upload completed.');
        } catch (\Exception $e) {
            $upload->update(['status' => 'failed', 'error_log' => $e->getMessage()]);
            return back()->with('error', 'Bulk upload failed: ' . $e->getMessage());
        }
    }
}
?>
