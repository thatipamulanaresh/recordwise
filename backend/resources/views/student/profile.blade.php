@php
    $student = $student ?? $current_student;
@endphp
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Portal - {{ $student->full_name }}</title>
    <!-- Tailwind CSS with Forms and Container Queries plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7ff 0%, #ecefff 100%);
            min-height: 100vh;
        }
        h1, h2, h3, h4, .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px -10px rgba(79, 70, 229, 0.1);
        }
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(79, 70, 229, 0.2);
        }
        .gradient-text {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .badge-indigo { background: rgba(79, 70, 229, 0.1); color: #4f46e5; }
        .badge-emerald { background: rgba(16, 185, 129, 0.1); color: #059669; }
        .badge-amber { background: rgba(245, 158, 11, 0.1); color: #d97706; }
        .badge-rose { background: rgba(244, 63, 94, 0.1); color: #e11d48; }
    </style>
</head>
<body class="py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Top Nav & Profile Banner -->
        <header class="glass-card rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <!-- Avatar / Icon representation -->
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-600 flex items-center justify-center text-white font-heading font-extrabold text-3xl shadow-lg shadow-indigo-200">
                    {{ strtoupper(substr($student->full_name, 0, 2)) }}
                </div>
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight">{{ $student->full_name }}</h1>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold badge-emerald">Active Student</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1 font-medium">Unique ID: <span class="text-indigo-600 font-bold font-heading">{{ $student->unique_id }}</span></p>
                    <p class="text-xs text-gray-400 mt-0.5">School: {{ $student->school->name ?? 'N/A' }} ({{ $student->school->district->name ?? 'N/A' }} District)</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 hover:text-gray-900 font-semibold text-sm transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="glass-card stat-card rounded-2xl p-5 flex flex-col justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Class & Section</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-2 font-heading">Grade {{ $student->class_grade }} - {{ $student->section }}</span>
                <span class="text-xs text-indigo-500 font-medium mt-2">Academic Year 2026</span>
            </div>
            
            <div class="glass-card stat-card rounded-2xl p-5 flex flex-col justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Overall Attendance</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-2 font-heading">{{ $student->attendance_percentage ?? 'N/A' }}%</span>
                <span class="text-xs text-gray-500 font-medium mt-2">Target benchmark is >90%</span>
            </div>

            <div class="glass-card stat-card rounded-2xl p-5 flex flex-col justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Latest BMI Info</span>
                @php
                    $latestHealth = $student->healthRecords->first();
                @endphp
                <span class="text-2xl sm:text-3xl font-extrabold text-indigo-600 mt-2 font-heading">{{ $latestHealth->bmi ?? 'N/A' }}</span>
                <span class="text-xs text-gray-500 font-medium mt-2">Weight: {{ $latestHealth->weight_kg ?? 'N/A' }} kg | Height: {{ $latestHealth->height_cm ?? 'N/A' }} cm</span>
            </div>

            <div class="glass-card stat-card rounded-2xl p-5 flex flex-col justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Guardian Contact</span>
                <span class="text-lg sm:text-xl font-bold text-gray-800 mt-2 font-heading truncate">{{ $student->guardian_name ?? 'N/A' }}</span>
                <span class="text-xs text-indigo-500 font-semibold mt-1 font-heading">{{ $student->guardian_phone ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Main Content Split Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left 2 Columns: Health & Academics -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Health Records Card -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-extrabold text-gray-900 font-heading">Health Records History</h2>
                                <p class="text-xs text-gray-500 font-medium">Latest school/government health checkup logs</p>
                            </div>
                        </div>
                    </div>

                    @if($student->healthRecords->isEmpty())
                        <div class="py-8 text-center border border-dashed border-gray-200 rounded-2xl">
                            <p class="text-sm text-gray-500 font-semibold">No health checkup records registered yet.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Visit Date</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Height / Weight</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">BMI</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Vision (L/R)</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Hearing</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Blood Group</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white text-sm">
                                    @foreach($student->healthRecords as $record)
                                        <tr>
                                            <td class="px-6 py-4 font-semibold text-gray-800 whitespace-nowrap">{{ $record->hospital_visit_date->format('d M Y') }}</td>
                                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $record->height_cm }} cm / {{ $record->weight_kg }} kg</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                                    @if($record->bmi >= 18.5 && $record->bmi <= 24.9) badge-emerald
                                                    @elseif($record->bmi >= 25) badge-amber
                                                    @else badge-rose @endif">
                                                    {{ $record->bmi }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $record->vision_left }} / {{ $record->vision_right }}</td>
                                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">Left: {{ $record->hearing_left }} | Right: {{ $record->hearing_right }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-0.5 rounded bg-red-50 text-red-600 font-bold text-xs uppercase tracking-wide border border-red-200">{{ $record->blood_group ?? 'O+' }}</span></td>
                                        </tr>
                                        @if($record->medical_notes)
                                            <tr class="bg-indigo-50/20">
                                                <td colspan="6" class="px-6 py-3 text-xs text-indigo-700 italic font-medium">
                                                    <strong>Medical Notes:</strong> {{ $record->medical_notes }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Academic Records Card -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-extrabold text-gray-900 font-heading">Academic & Performance Records</h2>
                                <p class="text-xs text-gray-500 font-medium">Subject marks, grading system and attendance</p>
                            </div>
                        </div>
                    </div>

                    @if($student->academicRecords->isEmpty())
                        <div class="py-8 text-center border border-dashed border-gray-200 rounded-2xl">
                            <p class="text-sm text-gray-500 font-semibold">No academic mark sheets registered yet.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Academic Year / Term</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Subject</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Marks Scored</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Grade</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Attendance (Days)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white text-sm">
                                    @foreach($student->academicRecords as $record)
                                        <tr>
                                            <td class="px-6 py-4 font-semibold text-gray-800 whitespace-nowrap">{{ $record->academic_year }} | Term {{ $record->term }}</td>
                                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap font-medium">{{ $record->subject }}</td>
                                            <td class="px-6 py-4 text-gray-700 whitespace-nowrap font-bold">{{ $record->marks_scored }} / {{ $record->marks_total }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold font-heading
                                                    @if(in_array($record->grade, ['A+', 'A'])) badge-emerald
                                                    @elseif($record->grade == 'B') badge-indigo
                                                    @elseif($record->grade == 'C') badge-amber
                                                    @else badge-rose @endif">
                                                    {{ $record->grade }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap font-semibold">{{ $record->attendance_days }} / {{ $record->total_school_days }} days</td>
                                        </tr>
                                        @if($record->teacher_comment)
                                            <tr class="bg-emerald-50/20">
                                                <td colspan="5" class="px-6 py-3 text-xs text-emerald-800 italic font-medium">
                                                    <strong>Teacher's Comment:</strong> {{ $record->teacher_comment }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Right Column: Remarks & Certificates -->
            <div class="space-y-8">
                
                <!-- Certificate Downloads -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center text-violet-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-extrabold text-gray-900 font-heading">Download Certificates</h2>
                            <p class="text-xs text-gray-500 font-medium">Generate official PDF certificates</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <a href="{{ route('student.download', ['type' => 'full_profile']) }}" class="flex items-center justify-between p-4 rounded-2xl border border-indigo-100 hover:border-indigo-300 bg-gradient-to-r from-indigo-50/50 to-indigo-100/30 hover:to-indigo-100/50 text-indigo-700 hover:text-indigo-900 font-semibold text-sm transition shadow-sm group">
                            <span>Complete Student Portfolio</span>
                            <span class="p-1.5 rounded-lg bg-indigo-600 text-white shadow shadow-indigo-200 group-hover:scale-105 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            </span>
                        </a>

                        <a href="{{ route('student.download', ['type' => 'health_summary']) }}" class="flex items-center justify-between p-4 rounded-2xl border border-emerald-100 hover:border-emerald-300 bg-gradient-to-r from-emerald-50/50 to-emerald-100/30 hover:to-emerald-100/50 text-emerald-700 hover:text-emerald-900 font-semibold text-sm transition shadow-sm group">
                            <span>Health Records Summary PDF</span>
                            <span class="p-1.5 rounded-lg bg-emerald-600 text-white shadow shadow-emerald-200 group-hover:scale-105 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            </span>
                        </a>

                        <a href="{{ route('student.download', ['type' => 'academic_report']) }}" class="flex items-center justify-between p-4 rounded-2xl border border-violet-100 hover:border-violet-300 bg-gradient-to-r from-violet-50/50 to-violet-100/30 hover:to-violet-100/50 text-violet-700 hover:text-violet-900 font-semibold text-sm transition shadow-sm group">
                            <span>Official Academic Report Card</span>
                            <span class="p-1.5 rounded-lg bg-violet-600 text-white shadow shadow-violet-200 group-hover:scale-105 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            </span>
                        </a>

                        <a href="{{ route('student.download', ['type' => 'achievement_list']) }}" class="flex items-center justify-between p-4 rounded-2xl border border-amber-100 hover:border-amber-300 bg-gradient-to-r from-amber-50/50 to-amber-100/30 hover:to-amber-100/50 text-amber-700 hover:text-amber-900 font-semibold text-sm transition shadow-sm group">
                            <span>Achievements & Honors List</span>
                            <span class="p-1.5 rounded-lg bg-amber-600 text-white shadow shadow-amber-200 group-hover:scale-105 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Remarks & Achievements Timeline -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-extrabold text-gray-900 font-heading">Remarks & Honors</h2>
                            <p class="text-xs text-gray-500 font-medium">Student milestones, behavior & honors</p>
                        </div>
                    </div>

                    @if($student->remarks->isEmpty())
                        <div class="py-8 text-center border border-dashed border-gray-200 rounded-2xl">
                            <p class="text-sm text-gray-500 font-semibold">No remark or honor entries found yet.</p>
                        </div>
                    @else
                        <div class="relative pl-6 border-l-2 border-indigo-100 space-y-6 ml-2">
                            @foreach($student->remarks as $remark)
                                <div class="relative">
                                    <!-- Dot badge representing the milestone -->
                                    <span class="absolute -left-8 top-1 w-4.5 h-4.5 rounded-full border-4 border-white shadow bg-indigo-600"></span>
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wide
                                                @if($remark->category === 'academic') badge-indigo
                                                @elseif($remark->category === 'sports') badge-emerald
                                                @elseif($remark->category === 'discipline') badge-rose
                                                @else badge-amber @endif">
                                                {{ $remark->category }}
                                            </span>
                                            <span class="text-xs font-bold text-gray-400 font-heading">{{ $remark->date_of_event->format('d M Y') }}</span>
                                        </div>
                                        <h3 class="text-sm font-bold text-gray-900 font-heading leading-snug">{{ $remark->title }}</h3>
                                        <p class="text-xs text-gray-500 font-medium leading-relaxed">{{ $remark->description }}</p>
                                        @if($remark->level)
                                            <span class="text-[11px] font-bold text-indigo-600 block mt-1">Level: {{ ucfirst($remark->level) }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

        </div>

        <footer class="text-center py-6 text-xs text-gray-400 font-medium">
            <p>&copy; 2026 RecordWise. All educational records verified by District Authority.</p>
        </footer>

    </div>
</body>
</html>
