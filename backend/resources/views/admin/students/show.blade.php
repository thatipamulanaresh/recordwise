@extends('layouts.admin')

@section('title', 'Student Profile')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Back Button --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.students.index') }}" class="text-sm font-semibold text-gray-500 hover:text-indigo-600 flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Directory
        </a>
    </div>

    {{-- Student Info Card --}}
    <div class="glass-card rounded-3xl p-6 sm:p-8 border-t-4 border-indigo-500">
        <div class="flex flex-col sm:flex-row sm:items-start gap-6">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-600 flex items-center justify-center text-white text-3xl font-extrabold shadow-lg shadow-indigo-200 shrink-0">
                {{ strtoupper(substr($student->full_name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <h2 class="text-2xl font-extrabold text-gray-900 font-heading tracking-tight">{{ $student->full_name }}</h2>
                <p class="text-sm text-gray-500 font-semibold mt-1">{{ $student->unique_id }}</p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Class / Section</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $student->class_grade }} / {{ $student->section ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Gender</p>
                        <p class="text-sm font-semibold text-gray-800">{{ ucfirst($student->gender) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Date of Birth</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $student->date_of_birth->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Guardian</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $student->guardian_name }}</p>
                        <p class="text-xs text-gray-500">{{ $student->guardian_phone }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-wrap gap-3">
        @if(in_array(auth()->user()->role, ['school_admin', 'admin', 'super_admin', 'health_partner', 'teacher']))
        <a href="{{ route('admin.health.create', $student->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-200 transition text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Health Record
        </a>
        @endif

        @if(in_array(auth()->user()->role, ['school_admin', 'admin', 'super_admin', 'teacher']))
        <a href="{{ route('admin.academic.create', $student->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-violet-600 hover:bg-violet-700 shadow-md shadow-violet-200 transition text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Academic Record
        </a>
        <a href="{{ route('admin.remarks.create', $student->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md shadow-amber-200 transition text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Remark
        </a>
        @endif
    </div>

    {{-- Health Records --}}
    <div class="glass-card rounded-3xl p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
            </div>
            <h3 class="text-lg font-extrabold text-gray-900 font-heading">Health Records</h3>
            <span class="ml-auto text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full">{{ $student->healthRecords->count() }} records</span>
        </div>

        @if($student->healthRecords->isEmpty())
            <p class="text-sm text-gray-400 italic">No health records have been logged yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Date</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Height</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Weight</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">BMI</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Vision (L/R)</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Hearing (L/R)</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Dental</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Blood</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->healthRecords as $hr)
                        <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3 font-semibold text-gray-800">{{ $hr->hospital_visit_date->format('d M Y') }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->height_cm ? $hr->height_cm . ' cm' : '-' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->weight_kg ? $hr->weight_kg . ' kg' : '-' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->bmi ?? '-' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->vision_left ?? '-' }} / {{ $hr->vision_right ?? '-' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->hearing_left ? ucwords(str_replace('_', ' ', $hr->hearing_left)) : '-' }} / {{ $hr->hearing_right ? ucwords(str_replace('_', ' ', $hr->hearing_right)) : '-' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->dental_status ? ucfirst($hr->dental_status) : '-' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $hr->blood_group ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Academic Records --}}
    <div class="glass-card rounded-3xl p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center text-violet-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            </div>
            <h3 class="text-lg font-extrabold text-gray-900 font-heading">Academic Records</h3>
            <span class="ml-auto text-xs font-bold bg-violet-100 text-violet-700 px-2.5 py-1 rounded-full">{{ $student->academicRecords->count() }} records</span>
        </div>

        @if($student->academicRecords->isEmpty())
            <p class="text-sm text-gray-400 italic">No academic records have been logged yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Year</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Term</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Subject</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Marks</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Grade</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Attendance</th>
                            <th class="text-left py-3 px-3 font-bold text-gray-500 text-xs uppercase">Comment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->academicRecords as $ar)
                        <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3 font-semibold text-gray-800">{{ $ar->academic_year }}</td>
                            <td class="py-3 px-3 text-gray-600">Term {{ $ar->term }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $ar->subject }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $ar->marks_scored }}/{{ $ar->marks_total }}</td>
                            <td class="py-3 px-3">
                                @php
                                    $gradeColors = [
                                        'A+' => 'bg-emerald-100 text-emerald-700',
                                        'A' => 'bg-green-100 text-green-700',
                                        'B' => 'bg-blue-100 text-blue-700',
                                        'C' => 'bg-amber-100 text-amber-700',
                                        'D' => 'bg-orange-100 text-orange-700',
                                        'F' => 'bg-red-100 text-red-700',
                                    ];
                                    $gColor = $gradeColors[$ar->grade] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold {{ $gColor }}">{{ $ar->grade }}</span>
                            </td>
                            <td class="py-3 px-3 text-gray-600">
                                @if($ar->attendance_days !== null && $ar->total_school_days !== null)
                                    {{ $ar->attendance_days }}/{{ $ar->total_school_days }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-3 text-gray-500 text-xs max-w-[200px] truncate">{{ $ar->teacher_comment ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Remarks & Achievements --}}
    <div class="glass-card rounded-3xl p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
            </div>
            <h3 class="text-lg font-extrabold text-gray-900 font-heading">Remarks & Achievements</h3>
            <span class="ml-auto text-xs font-bold bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full">{{ $student->remarks->count() }} entries</span>
        </div>

        @if($student->remarks->isEmpty())
            <p class="text-sm text-gray-400 italic">No remarks or achievements recorded yet.</p>
        @else
            <div class="space-y-3">
                @foreach($student->remarks as $remark)
                <div class="p-4 rounded-xl bg-gray-50/80 border border-gray-100">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold {{ $remark->category === 'achievement' ? 'bg-emerald-100 text-emerald-700' : ($remark->category === 'disciplinary' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ ucfirst($remark->category ?? 'General') }}
                        </span>
                        @if($remark->level)
                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">{{ ucfirst($remark->level) }}</span>
                        @endif
                        <span class="text-xs text-gray-400 font-semibold">{{ $remark->date_of_event ? $remark->date_of_event->format('d M Y') : '-' }}</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-800">{{ $remark->title ?? '-' }}</p>
                    @if($remark->description)
                    <p class="text-sm text-gray-600 mt-1">{{ $remark->description }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
