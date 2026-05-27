@extends('layouts.admin')

@section('title', 'Student Directory')

@section('content')
<div class="space-y-6">
    <!-- Student List Section -->
    <div class="glass-card rounded-3xl overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-extrabold text-gray-900 font-heading">Student Directory</h2>
                <p class="text-xs text-gray-500 font-medium mt-1">Manage and update student records</p>
            </div>
            
            <form action="{{ route('admin.students.index') }}" method="GET" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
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
                    <a href="{{ route('admin.students.index') }}" class="px-4 py-2 text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-xl transition flex items-center justify-center">Clear</a>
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
