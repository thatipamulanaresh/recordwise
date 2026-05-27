@php
    $student = $student ?? $current_student;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Comprehensive Student Portfolio Certificate</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 13px; line-height: 1.5; padding: 20px; }
        .header { text-align: center; border-bottom: 3px double #4f46e5; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { font-size: 24px; color: #4f46e5; margin: 0 0 5px 0; letter-spacing: 1px; }
        .header p { margin: 0; font-size: 12px; color: #666; font-weight: 500; }
        .cert-title { text-align: center; margin-bottom: 25px; }
        .cert-title h2 { font-size: 18px; color: #1e1b4b; text-transform: uppercase; border-bottom: 1px solid #ddd; display: inline-block; padding-bottom: 5px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .meta-table td { padding: 8px 10px; border: 1px solid #e5e7eb; }
        .meta-table td.label { font-weight: bold; background-color: #f9fafb; color: #4b5563; width: 25%; }
        
        .section-header { font-size: 14px; font-weight: bold; color: white; background-color: #4f46e5; padding: 6px 10px; margin-top: 25px; margin-bottom: 10px; text-transform: uppercase; border-radius: 3px; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table th { background-color: #f3f4f6; color: #374151; font-weight: bold; text-align: left; padding: 8px 10px; font-size: 11px; border-bottom: 2px solid #e5e7eb; }
        .data-table td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        .data-table tr:nth-child(even) { background-color: #f9fafb; }
        
        .category-badge { display: inline-block; padding: 2px 5px; font-size: 9px; font-weight: bold; text-transform: uppercase; color: white; border-radius: 2px; }
        
        .footer { margin-top: 50px; width: 100%; }
        .footer-table { width: 100%; }
        .footer-table td { width: 50%; text-align: center; vertical-align: bottom; }
        .sig-line { width: 180px; border-bottom: 1px solid #333; margin: 0 auto 5px auto; }
        .sig-text { font-size: 10px; color: #666; font-weight: bold; }
        
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RECORDWISE STUDENT RECORDS PLATFORM</h1>
        <p>Verified Comprehensive Student Portfolio Registry</p>
    </div>

    <div class="cert-title">
        <h2>Official Comprehensive Student Portfolio</h2>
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

    <!-- SECTION 1: HEALTH -->
    <div class="section-header">Section I: Health & Physical History</div>
    @if($student->healthRecords->isEmpty())
        <p style="color: #666; font-style: italic;">No health history records available.</p>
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
                        <td style="font-weight: bold;">{{ $record->bmi }}</td>
                        <td>{{ $record->vision_left }} / {{ $record->vision_right }}</td>
                        <td>Left: {{ $record->hearing_left }} | Right: {{ $record->hearing_right }}</td>
                        <td style="font-weight: bold; color: #e11d48;">{{ $record->blood_group ?? 'O+' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- SECTION 2: ACADEMICS -->
    <div class="section-header">Section II: Academic Performance Ledger</div>
    @if($student->academicRecords->isEmpty())
        <p style="color: #666; font-style: italic;">No academic performance records available.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Year / Term</th>
                    <th>Subject</th>
                    <th>Marks Scored</th>
                    <th>Grade</th>
                    <th>Attendance</th>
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
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="page-break"></div>

    <div class="header">
        <h1>RECORDWISE STUDENT RECORDS PLATFORM</h1>
        <p>Verified Comprehensive Student Portfolio Registry (Page 2)</p>
    </div>

    <!-- SECTION 3: REMARKS & MILESTONES -->
    <div class="section-header">Section III: Remarks, Milestones & Co-curricular Honors</div>
    @if($student->remarks->isEmpty())
        <p style="color: #666; font-style: italic;">No remarks or honors recorded.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 20%;">Category & Level</th>
                    <th style="width: 25%;">Title</th>
                    <th style="width: 40%;">Remarks & Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->remarks as $remark)
                    <tr>
                        <td style="font-weight: bold;">{{ $remark->date_of_event->format('d M Y') }}</td>
                        <td>
                            @php
                                $bgColor = '#d97706';
                                if ($remark->category === 'academic') $bgColor = '#4f46e5';
                                if ($remark->category === 'sports') $bgColor = '#10b981';
                                if ($remark->category === 'discipline') $bgColor = '#e11d48';
                            @endphp
                            <span class="category-badge" style="background-color: {{ $bgColor }};">{{ $remark->category }}</span>
                            @if($remark->level)
                                <div style="font-size: 9px; color: #666; margin-top: 3px;">Level: {{ ucfirst($remark->level) }}</div>
                            @endif
                        </td>
                        <td style="font-weight: bold;">{{ $remark->title }}</td>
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
                    <div class="sig-text">School Principal Signature & Stamp</div>
                </td>
                <td>
                    <div class="sig-line"></div>
                    <div class="sig-text">District Education Authority Seal</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
