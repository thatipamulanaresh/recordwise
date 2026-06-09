<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\UploadHistory;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentImport;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentUploadController extends Controller
{
    /**
     * Download CSV template for students.
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students_template.csv"',
        ];
        $columns = [
            'unique_id',
            'school_id',
            'full_name',
            'date_of_birth',
            'gender',
            'class_grade',
            'section',
            'guardian_name',
            'guardian_email',
            'guardian_phone',
            'is_active',
        ];
        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Handle bulk upload of students via CSV or XLSX.
     */
    public function bulkUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx',
        ]);

        $user = Auth::user();
        $upload = UploadHistory::create([
            'user_id' => $user->id,
            'type' => 'student',
            'original_file_name' => $request->file('file')->getClientOriginalName(),
            'status' => 'pending',
        ]);

        // Queue the import job
        Excel::queueImport(new StudentImport($upload->id), $request->file('file'));

        return back()->with('success', 'Student bulk upload queued.');
    }
}
?>
