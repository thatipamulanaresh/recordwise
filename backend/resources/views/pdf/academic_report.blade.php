@php
    $student = $student ?? $current_student;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Academic Progress Report</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 13px; line-height: 1.5; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #10b981; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { font-size: 24px; color: #10b981; margin: 0 0 5px 0; letter-spacing: 1px; }
        .header p { margin: 0; font-size: 12px; color: #666; font-weight: 500; }
        .cert-title { text-align: center; margin-bottom: 30px; }
        .cert-title h2 { font-size: 18px; color: #064e3b; text-transform: uppercase; border-bottom: 1px solid #ddd; display: inline-block; padding-bottom: 5px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .meta-table td { padding: 8px 10px; border: 1px solid #e5e7eb; }
        .meta-table td.label { font-weight: bold; background-color: #f9fafb; color: #4b5563; width: 25%; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table th { background-color: #10b981; color: white; font-weight: bold; text-align: left; padding: 10px; font-size: 12px; }
        .data-table td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; }
        .data-table tr:nth-child(even) { background-color: #f9fafb; }
        .footer { margin-top: 80px; width: 100%; }
        .footer-table { width: 100%; }
        .footer-table td { width: 50%; text-align: center; vertical-align: bottom; }
        .sig-line { width: 200px; border-bottom: 1px solid #333; margin: 0 auto 5px auto; }
        .sig-text { font-size: 11px; color: #666; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RECORDWISE STUDENT RECORDS PLATFORM</h1>
        <p>Official Academic Assessment Registry</p>
    </div>

    <div class="cert-title">
        <h2>Official Academic Progress Report Card</h2>
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Student Name</td>
            <td>{{ $student->full_name }}</td>
            <td class="label">Student ID</td>
            <td style="font-family: monospace; font-weight: bold; color: #10b981;">{{ $student->unique_id }}</td>
        </tr>
        <tr>
            <td class="label">Date of Birth</td>
            <td>{{ $student->date_of_birth->format('d M Y') }}</td>
            <td class="label">Gender</td>
            <td>{{ ucfirst($student->gender) }}</td>
        </tr>
        <tr>
            <td class="label">Class & Section</td>
            <td>Grade {{ $student->class_grade }} - {{ $student->section }}</td>
            <td class="label">Guardian Name</td>
            <td>{{ $student->guardian_name }}</td>
        </tr>
        <tr>
            <td class="label">School name</td>
            <td>{{ $student->school->name ?? 'N/A' }}</td>
            <td class="label">District</td>
            <td>{{ $student->school->district->name ?? 'N/A' }}</td>
        </tr>
    </table>

    <h3 style="color: #064e3b; margin-bottom: 10px;">Subject & Performance Summary</h3>
    @if($student->academicRecords->isEmpty())
        <p style="text-align: center; color: #666; padding: 20px; border: 1px dashed #ccc; border-radius: 4px;">No academic performance records available.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Academic Year / Term</th>
                    <th>Subject</th>
                    <th>Marks Scored</th>
                    <th>Grade</th>
                    <th>Attendance (Days)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->academicRecords as $record)
                    <tr>
                        <td style="font-weight: bold;">{{ $record->academic_year }} | Term {{ $record->term }}</td>
                        <td style="font-weight: 500;">{{ $record->subject }}</td>
                        <td style="font-weight: bold;">{{ $record->marks_scored }} / {{ $record->marks_total }}</td>
                        <td style="font-weight: bold; color: #10b981;">{{ $record->grade }}</td>
                        <td>{{ $record->attendance_days }} / {{ $record->total_school_days }} days</td>
                    </tr>
                    @if($record->teacher_comment)
                        <tr>
                            <td colspan="5" style="padding: 5px 10px; background-color: #f0fdf4; font-size: 11px; color: #047857; font-style: italic;">
                                <strong>Teacher's Remarks:</strong> "{{ $record->teacher_comment }}"
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 25px; background-color: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 8px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="font-weight: bold; width: 40%;">Overall Cumulative Attendance Rate:</td>
                    <td style="font-weight: bold; color: #10b981; font-size: 16px;">{{ $student->attendance_percentage ?? 'N/A' }}%</td>
                </tr>
            </table>
        </div>
    @endif

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">Class Teacher Signature</div>
                </td>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">Principal / Headmaster Stamp</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
