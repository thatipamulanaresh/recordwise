@extends('layouts.admin')

@section('title', 'Manage Student Profile')

@section('content')
<div class="space-y-6">

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.students.index') }}" class="text-sm font-semibold text-gray-500 hover:text-indigo-600 flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Directory
        </a>
    </div>

    <!-- Top Nav & Profile Banner -->
    <header class="glass-card rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-600 flex items-center justify-center text-white font-heading font-extrabold text-3xl shadow-lg shadow-indigo-200">
                {{ strtoupper(substr($student->full_name, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight font-heading">{{ $student->full_name }}</h1>
                    @if($student->is_active)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Active</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Inactive</span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mt-1 font-medium">Unique ID: <span class="text-indigo-600 font-bold font-heading">{{ $student->unique_id }}</span></p>
                <p class="text-xs text-gray-400 mt-0.5">Grade {{ $student->class_grade }} - {{ $student->section ?? 'N/A' }}</p>
            </div>
        </div>
        @if(in_array(auth()->user()->role, ['school_admin', 'admin', 'super_admin']))
        <div class="flex items-center gap-4">
            <button type="button" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition shadow-md shadow-indigo-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                Edit Details
            </button>
        </div>
        @endif
    </header>

    <!-- Detailed Modules Split -->
    <div class="grid grid-cols-1 {{ auth()->user()->role === 'health_partner' ? 'max-w-2xl' : 'xl:grid-cols-3' }} gap-6">
        
        <!-- Health Records -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6 {{ auth()->user()->role === 'health_partner' ? 'col-span-full' : '' }}">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 font-heading">Health Records</h2>
                    </div>
                </div>
                <a href="{{ route('admin.health.create', $student->id) }}" class="p-2 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 transition" title="Add Health Record">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                </a>
            </div>

            @if($student->healthRecords->isEmpty())
                <div class="py-8 text-center border border-dashed border-gray-200 rounded-2xl bg-gray-50/50">
                    <p class="text-sm text-gray-500 font-semibold">No health records found.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($student->healthRecords as $record)
                        <div class="p-4 rounded-xl border border-emerald-100 bg-emerald-50/20">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-bold text-emerald-600">{{ $record->hospital_visit_date->format('d M Y') }}</span>
                                <span class="text-xs font-semibold text-gray-400">By {{ $record->enteredBy->name ?? 'System' }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-sm mt-3">
                                <div><span class="text-gray-500">BMI:</span> <span class="font-bold">{{ $record->bmi }}</span></div>
                                <div><span class="text-gray-500">Height:</span> <span class="font-bold">{{ $record->height_cm }}cm</span></div>
                                <div><span class="text-gray-500">Weight:</span> <span class="font-bold">{{ $record->weight_kg }}kg</span></div>
                                <div><span class="text-gray-500">Blood:</span> <span class="font-bold text-red-500">{{ $record->blood_group ?? 'N/A' }}</span></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if(auth()->user()->role !== 'health_partner')
        <!-- Academic Records -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6 xl:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center text-violet-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 font-heading">Academic Logs</h2>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.academic.create', $student->id) }}" class="p-2 rounded-lg bg-violet-50 text-violet-600 hover:bg-violet-100 hover:text-violet-700 transition" title="Add Academic Record">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    </a>
                    <a href="{{ route('admin.remarks.create', $student->id) }}" class="p-2 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 hover:text-amber-700 transition" title="Add Remark">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Marks -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 font-heading">Subject Marks</h3>
                    @if($student->academicRecords->isEmpty())
                        <div class="py-6 text-center border border-dashed border-gray-200 rounded-2xl bg-gray-50/50">
                            <p class="text-xs text-gray-500 font-semibold">No academic data found.</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($student->academicRecords as $record)
                                <div class="p-3 rounded-xl border border-gray-100 flex items-center justify-between hover:bg-gray-50 transition">
                                    <div>
                                        <div class="text-sm font-bold text-gray-800">{{ $record->subject }}</div>
                                        <div class="text-[10px] text-gray-500 font-semibold uppercase">{{ $record->academic_year }} - Term {{ $record->term }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-extrabold text-indigo-600">{{ $record->marks_scored }} <span class="text-gray-400 font-medium">/ {{ $record->marks_total }}</span></div>
                                        <div class="text-xs font-bold text-gray-500">Grade {{ $record->grade }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Remarks -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 font-heading">Remarks & Honors</h3>
                    @if($student->remarks->isEmpty())
                        <div class="py-6 text-center border border-dashed border-gray-200 rounded-2xl bg-gray-50/50">
                            <p class="text-xs text-gray-500 font-semibold">No remarks found.</p>
                        </div>
                    @else
                        <div class="space-y-4 relative pl-4 border-l-2 border-indigo-100 ml-2">
                            @foreach($student->remarks as $remark)
                                <div class="relative">
                                    <span class="absolute -left-6 top-1 w-3.5 h-3.5 rounded-full border-2 border-white shadow bg-amber-500"></span>
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-gray-500">{{ $remark->date_of_event->format('M d, Y') }}</span>
                                            <span class="text-[10px] uppercase font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">{{ $remark->category }}</span>
                                        </div>
                                        <p class="text-sm font-bold text-gray-800">{{ $remark->title }}</p>
                                        <p class="text-xs text-gray-600 font-medium">{{ $remark->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
        @endif

    </div>
</div>
@endsection
