@extends('layouts.admin')

@section('title', 'Add Academic Record')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.students.show', $student->id) }}" class="text-sm font-semibold text-gray-500 hover:text-violet-600 flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Profile
        </a>
    </div>

    <div class="glass-card rounded-3xl p-6 sm:p-10 border-t-4 border-violet-500">
        <div class="mb-8 border-b border-gray-100 pb-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-violet-50 flex items-center justify-center text-violet-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 font-heading tracking-tight">New Academic Log</h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Recording class progress for <span class="font-bold text-gray-800">{{ $student->full_name }}</span> ({{ $student->unique_id }})</p>
            </div>
        </div>

        <form action="{{ route('admin.academic.store', $student->id) }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Academic Session Details -->
                <div class="space-y-6 md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-violet-500 pl-3">Session & Term</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="academic_year" class="block text-sm font-semibold text-gray-700 mb-2">Academic Year *</label>
                            <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', date('Y') . '-' . (date('Y') + 1)) }}" required placeholder="e.g. 2026-2027" pattern="\d{4}-\d{4}" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                            <span class="text-[10px] text-gray-400 mt-1 block">Format: YYYY-YYYY</span>
                        </div>

                        <div>
                            <label for="term" class="block text-sm font-semibold text-gray-700 mb-2">Term / Semester *</label>
                            <select name="term" id="term" required class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                                <option value="1" {{ old('term') == '1' ? 'selected' : '' }}>Term 1</option>
                                <option value="2" {{ old('term') == '2' ? 'selected' : '' }}>Term 2</option>
                                <option value="3" {{ old('term') == '3' ? 'selected' : '' }}>Term 3</option>
                            </select>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Subject Name *</label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required placeholder="e.g. Mathematics" max="60" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                        </div>
                    </div>
                </div>

                <!-- Marks & Attendance -->
                <div class="space-y-6">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-indigo-500 pl-3">Grades & Marks</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="marks_scored" class="block text-sm font-semibold text-gray-700 mb-2">Marks Scored *</label>
                            <input type="number" step="0.1" name="marks_scored" id="marks_scored" value="{{ old('marks_scored') }}" required min="0" placeholder="e.g. 85" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                        </div>
                        <div>
                            <label for="marks_total" class="block text-sm font-semibold text-gray-700 mb-2">Total Marks *</label>
                            <input type="number" step="0.1" name="marks_total" id="marks_total" value="{{ old('marks_total', 100) }}" required min="1" placeholder="e.g. 100" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-emerald-500 pl-3">Attendance (Optional)</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="attendance_days" class="block text-sm font-semibold text-gray-700 mb-2">Days Present</label>
                            <input type="number" name="attendance_days" id="attendance_days" value="{{ old('attendance_days') }}" min="0" placeholder="e.g. 88" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                        </div>
                        <div>
                            <label for="total_school_days" class="block text-sm font-semibold text-gray-700 mb-2">Total School Days</label>
                            <input type="number" name="total_school_days" id="total_school_days" value="{{ old('total_school_days') }}" min="0" placeholder="e.g. 90" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">
                        </div>
                    </div>
                </div>

                <!-- Teacher Comment -->
                <div class="space-y-6 md:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-gray-500 pl-3">Evaluation Comment</h3>
                    
                    <div>
                        <label for="teacher_comment" class="block text-sm font-semibold text-gray-700 mb-2">Academic Remarks (Optional)</label>
                        <textarea name="teacher_comment" id="teacher_comment" rows="3" placeholder="Feedback on student progress, areas for improvement, or overall behavior..." class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-violet-500 focus:border-violet-500 py-3">{{ old('teacher_comment') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.students.show', $student->id) }}" class="px-6 py-3 rounded-xl font-bold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white bg-violet-600 hover:bg-violet-700 shadow-md shadow-violet-200 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    Save Academic Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
