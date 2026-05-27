<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\CertificateDownload;
use Barryvdh\DomPDF\Facade\Pdf;

class DownloadController extends Controller
{
    public function download(Request $request, $type)
    {
        $validTypes = ['health_summary', 'academic_report', 'achievement_list', 'full_profile'];
        
        if (!in_array($type, $validTypes)) {
            abort(404, 'Invalid certificate type.');
        }

        $uniqueId = session('student_unique_id');
        $student = Student::withoutGlobalScopes()
            ->with(['school.district', 'healthRecords.enteredBy', 'academicRecords.enteredBy', 'remarks.enteredBy'])
            ->where('unique_id', $uniqueId)
            ->firstOrFail();

        // 1. Log to certificate_downloads (audit log)
        CertificateDownload::create([
            'student_id' => $student->id,
            'certificate_type' => $type,
            'downloaded_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        // 2. Generate PDF using DomPDF
        $pdfView = "pdf.{$type}";
        
        // DomPDF optimization settings
        $pdf = Pdf::loadView($pdfView, compact('student'))
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false); // Faster generation

        $filename = "{$student->unique_id}_{$type}.pdf";

        return $pdf->stream($filename);
    }
}
