@php
    $student = $student ?? $current_student;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Health Summary Certificate</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 13px; line-height: 1.5; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { font-size: 24px; color: #4f46e5; margin: 0 0 5px 0; letter-spacing: 1px; }
        .header p { margin: 0; font-size: 12px; color: #666; font-weight: 500; }
        .cert-title { text-align: center; margin-bottom: 30px; }
        .cert-title h2 { font-size: 18px; color: #1e1b4b; text-transform: uppercase; border-bottom: 1px solid #ddd; display: inline-block; padding-bottom: 5px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .meta-table td { padding: 8px 10px; border: 1px solid #e5e7eb; }
        .meta-table td.label { font-weight: bold; background-color: #f9fafb; color: #4b5563; width: 25%; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table th { background-color: #4f46e5; color: white; font-weight: bold; text-align: left; padding: 10px; font-size: 12px; }
        .data-table td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; }
        .data-table tr:nth-child(even) { background-color: #f9fafb; }
        .notes-box { background-color: #eef2ff; border-left: 4px solid #4f46e5; padding: 12px; margin-top: 20px; font-style: italic; font-size: 12px; color: #3730a3; }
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
        <p>Official Health & Medical Assessment Registry</p>
    </div>

    <div class="cert-title">
        <h2>Official Health Summary Certificate</h2>
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Student Name</td>
            <td>{{ $student->full_name }}</td>
            <td class="label">Student ID</td>
            <td style="font-family: monospace; font-weight: bold; color: #4f46e5;">{{ $student->unique_id }}</td>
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

    <h3 style="color: #1e1b4b; margin-bottom: 10px;">Visit & Assessment History</h3>
    @if($student->healthRecords->isEmpty())
        <p style="text-align: center; color: #666; padding: 20px; border: 1px dashed #ccc; border-radius: 4px;">No health history records available.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Visit Date</th>
                    <th>Height / Weight</th>
                    <th>Calculated BMI</th>
                    <th>Vision (L/R)</th>
                    <th>Hearing (L/R)</th>
                    <th>Blood Group</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->healthRecords as $record)
                    <tr>
                        <td style="font-weight: bold;">{{ $record->hospital_visit_date->format('d M Y') }}</td>
                        <td>{{ $record->height_cm }} cm / {{ $record->weight_kg }} kg</td>
                        <td style="font-weight: bold; color: #4f46e5;">{{ $record->bmi }}</td>
                        <td>Left: {{ $record->vision_left }} | Right: {{ $record->vision_right }}</td>
                        <td>Left: {{ $record->hearing_left }} | Right: {{ $record->hearing_right }}</td>
                        <td style="font-weight: bold; color: #e11d48;">{{ $record->blood_group ?? 'O+' }}</td>
                    </tr>
                    @if($record->medical_notes)
                        <tr>
                            <td colspan="6" style="padding: 5px 10px; background-color: #f5f7ff; font-size: 11px; color: #4f46e5;">
                                <strong>Assessment Notes:</strong> {{ $record->medical_notes }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">Medical Officer Signature</div>
                </td>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">District Health Board Stamp</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
