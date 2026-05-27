@extends('layouts.admin')

@section('title', 'Overview Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Total Students</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
            </div>
            <span class="text-3xl font-extrabold text-gray-800 font-heading">{{ number_format($totalStudents) }}</span>
            <span class="text-xs text-emerald-500 font-medium mt-2 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                Registered in System
            </span>
        </div>

        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Health Records</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                </div>
            </div>
            <span class="text-3xl font-extrabold text-gray-800 font-heading">{{ $healthCompletePct }}%</span>
            <span class="text-xs text-gray-500 font-medium mt-2">Coverage across all students</span>
        </div>

        @if(auth()->user()->role === 'health_partner')
        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Health Logs Added</span>
                <div class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center text-violet-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <span class="text-3xl font-extrabold text-gray-800 font-heading">+{{ number_format($healthEntriesThisMonth) }}</span>
            <span class="text-xs text-gray-500 font-medium mt-2">Added this month</span>
        </div>

        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Pending Health Logs</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <span class="text-3xl font-extrabold text-gray-800 font-heading">{{ number_format($pendingCompletionsCount) }}</span>
            <span class="text-xs text-rose-500 font-medium mt-2">Students missing health records</span>
        </div>
        @else
        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Academic Entries</span>
                <div class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center text-violet-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
            </div>
            <span class="text-3xl font-extrabold text-gray-800 font-heading">+{{ number_format($academicEntriesThisMonth) }}</span>
            <span class="text-xs text-gray-500 font-medium mt-2">Added this month</span>
        </div>

        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Pending Profiles</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <span class="text-3xl font-extrabold text-gray-800 font-heading">{{ number_format($pendingCompletionsCount) }}</span>
            <span class="text-xs text-rose-500 font-medium mt-2">Missing health or academic data</span>
        </div>
        @endif
    </div>

    @if(auth()->user()->role === 'health_partner')
    <!-- Assessment Form Section -->
    <div class="glass-card rounded-3xl overflow-hidden mb-6">
        <div class="p-6 sm:p-8 border-b border-gray-100">
            <h2 class="text-xl font-extrabold text-gray-900 font-heading">Health Assessment Form</h2>
            <p class="text-xs text-gray-500 font-medium mt-1">Fill out the assessment form below. (Please replace the generic form URL with your actual 3rd party form link)</p>
        </div>
        <div class="p-6 sm:p-8 border-t border-gray-100 bg-gray-50/50">
            <div class="max-w-2xl mx-auto text-center">
                <form id="health-record-redirect-form" class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 font-heading mb-4 text-center">Select Student to Add Health Record</label>
                        <select id="health_student_id" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm text-sm p-3" required>
                            <option value="">Select a Student...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->unique_id }} - {{ $student->full_name }} (Grade {{ $student->class_grade }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-center mt-6">
                        <button type="button" onclick="redirectToHealthForm()" class="inline-flex items-center justify-center rounded-xl border border-transparent bg-indigo-600 px-8 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200 w-full sm:w-auto">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Open Default Health Record Form
                        </button>
                    </div>
                </form>
            </div>
            
            <script>
                function redirectToHealthForm() {
                    const studentId = document.getElementById('health_student_id').value;
                    if (!studentId) {
                        alert('Please select a student first.');
                        return;
                    }
                    // Redirect to the default health record creation route
                    window.location.href = `/admin/students/${studentId}/health/create`;
                }
            </script>
        </div>
    </div>
    @endif

    <!-- Student List Section -->
    <div class="glass-card rounded-3xl overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-extrabold text-gray-900 font-heading">Student Directory</h2>
                <p class="text-xs text-gray-500 font-medium mt-1">Manage and update student records</p>
            </div>
            
            <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID or Name" class="pl-9 w-full sm:w-64 border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                </div>
                <select name="class_grade" onchange="this.form.submit()" class="border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500 shadow-sm font-semibold text-gray-600">
                    <option value="">All Classes</option>
                    @foreach($classGrades as $grade)
                        <option value="{{ $grade }}" {{ request('class_grade') == $grade ? 'selected' : '' }}>Grade {{ $grade }}</option>
                    @endforeach
                </select>
                @if(request()->has('search') || request()->has('class_grade'))
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-xl transition flex items-center justify-center">Clear</a>
                @endif
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Student</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Class/Sec</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Health Logs</th>
                        @if(auth()->user()->role !== 'health_partner')
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Academic Logs</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Remarks</th>
                        @endif
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider font-heading">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white/50 text-sm">
                    @forelse($students as $student)
                        <tr class="hover:bg-white transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold font-heading shadow-sm border border-indigo-200/50">
                                        {{ strtoupper(substr($student->full_name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 font-heading">{{ $student->full_name }}</div>
                                        <div class="text-xs text-indigo-600 font-semibold">{{ $student->unique_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-600">
                                Grade {{ $student->class_grade }} - {{ $student->section ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($student->health_records_count > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $student->health_records_count }} Records
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Missing
                                    </span>
                                @endif
                            </td>
                            @if(auth()->user()->role !== 'health_partner')
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-violet-50 text-violet-700 border border-violet-200">
                                    {{ $student->academic_records_count }} Entries
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $student->remarks_count }} Logs
                                </span>
                            </td>
                            @endif
                            <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                <a href="{{ route('admin.students.show', $student->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition font-bold text-xs inline-flex items-center gap-1">
                                    Manage <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'health_partner' ? 4 : 6 }}" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-semibold text-gray-900">No students found</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating a new student record.</p>
                                <div class="mt-6">
                                    <a href="{{ route('admin.students.create') }}" class="inline-flex items-center rounded-xl border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                        <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                                        </svg>
                                        Register Student
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-100 bg-gray-50/50">
            {{ $students->links('pagination::tailwind') }}
        </div>
    </div>
</div>
@endsection
