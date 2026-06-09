<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Http\Requests\StoreSectionRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SectionController extends Controller
{
    /**
     * Download CSV template for sections.
     */
    public function downloadTemplate(): \Illuminate\Http\Response
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sections_template.csv"',
        ];
        $columns = ['class_id','name'];
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Handle bulk upload of sections via CSV or XLSX.
     */
    public function bulkUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx',
        ]);

        $user = Auth::user();
        $upload = UploadHistory::create([
            'user_id' => $user->id,
            'type' => 'section',
            'original_file_name' => $request->file('file')->getClientOriginalName(),
            'status' => 'processing',
        ]);

        try {
            Excel::import(new \App\Imports\SectionImport($upload->id), $request->file('file'));
            $upload->update(['status' => 'completed']);
            return back()->with('success', 'Section bulk upload completed.');
        } catch (\Exception $e) {
            $upload->update(['status' => 'failed', 'error_log' => $e->getMessage()]);
            return back()->with('error', 'Bulk upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Display a listing of sections.
     */
    public function index(): View
    {
        $sections = Section::all();
        return view('superadmin.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new section.
     */
    public function create(): View
    {
        return view('superadmin.sections.create');
    }

    /**
     * Store a newly created section.
     */
    public function store(StoreSectionRequest $request): RedirectResponse
    {
        Section::create($request->validated());
        return redirect()->route('super.sections.index')
            ->with('success', 'Section created successfully.');
    }

    /**
     * Show the form for editing the specified section.
     */
    public function edit(Section $section): View
    {
        return view('superadmin.sections.edit', compact('section'));
    }

    /**
     * Update the specified section.
     */
    public function update(StoreSectionRequest $request, Section $section): RedirectResponse
    {
        $section->update($request->validated());
        return redirect()->route('super.sections.index')
            ->with('success', 'Section updated successfully.');
    }

    /**
     * Remove the specified section.
     */
    public function destroy(Section $section): RedirectResponse
    {
        $section->delete();
        return redirect()->route('super.sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}
?>
