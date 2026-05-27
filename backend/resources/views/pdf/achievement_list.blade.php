@php
    $student = $student ?? $current_student;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Achievements & Honors List</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 13px; line-height: 1.5; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #d97706; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { font-size: 24px; color: #d97706; margin: 0 0 5px 0; letter-spacing: 1px; }
        .header p { margin: 0; font-size: 12px; color: #666; font-weight: 500; }
        .cert-title { text-align: center; margin-bottom: 30px; }
        .cert-title h2 { font-size: 18px; color: #78350f; text-transform: uppercase; border-bottom: 1px solid #ddd; display: inline-block; padding-bottom: 5px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .meta-table td { padding: 8px 10px; border: 1px solid #e5e7eb; }
        .meta-table td.label { font-weight: bold; background-color: #f9fafb; color: #4b5563; width: 25%; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table th { background-color: #d97706; color: white; font-weight: bold; text-align: left; padding: 10px; font-size: 12px; }
        .data-table td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; vertical-align: top; }
        .data-table tr:nth-child(even) { background-color: #f9fafb; }
        .category-badge { display: inline-block; padding: 2px 6px; font-size: 10px; font-weight: bold; text-transform: uppercase; color: white; border-radius: 3px; }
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
        <p>Official Co-Curricular & Remarks Registry</p>
    </div>

    <div class="cert-title">
        <h2>Official Achievements & Remarks Certificate</h2>
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Student Name</td>
            <td>{{ $student->full_name }}</td>
            <td class="label">Student ID</td>
            <td style="font-family: monospace; font-weight: bold; color: #d97706;">{{ $student->unique_id }}</td>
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

    <h3 style="color: #78350f; margin-bottom: 10px;">Milestones & Co-Curricular achievements</h3>
    @if($student->remarks->isEmpty())
        <p style="text-align: center; color: #666; padding: 20px; border: 1px dashed #ccc; border-radius: 4px;">No honors or remarks registered yet.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 20%;">Category & Level</th>
                    <th style="width: 25%;">Milestone / Title</th>
                    <th style="width: 40%;">Description & Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->remarks as $remark)
                    <tr>
                        <td style="font-weight: bold;">{{ $remark->date_of_event->format('d M Y') }}</td>
                        <td>
                            @php
                                $bgColor = '#d97706'; // default amber
                                if ($remark->category === 'academic') $bgColor = '#4f46e5';
                                if ($remark->category === 'sports') $bgColor = '#10b981';
                                if ($remark->category === 'discipline') $bgColor = '#e11d48';
                            @endphp
                            <span class="category-badge" style="background-color: {{ $bgColor }};">{{ $remark->category }}</span>
                            @if($remark->level)
                                <div style="font-size: 10px; font-weight: bold; color: #666; margin-top: 4px;">Level: {{ ucfirst($remark->level) }}</div>
                            @endif
                        </td>
                        <td style="font-weight: bold; color: #1e1b4b;">{{ $remark->title }}</td>
                        <td>{{ $remark->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">Teacher / Evaluator Signature</div>
                </td>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">Principal / Institution Stamp</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
