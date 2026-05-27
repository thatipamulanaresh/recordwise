@extends('layouts.admin')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">Student Directory</h2>
        <form method="GET" action="{{ route('teacher.students') }}" class="flex gap-2">
            <input type="text" name="search" placeholder="Search ID or Name" value="{{ request('search') }}" class="border rounded px-2 py-1" />
            <select name="class_grade" onchange="this.form.submit()" class="border rounded px-2 py-1">
                <option value="">All Classes</option>
                @foreach($classGrades as $grade)
                    <option value="{{ $grade }}" {{ request('class_grade') == $grade ? 'selected' : '' }}>Grade {{ $grade }}</option>
                @endforeach
            </select>
            @if(request()->has('search') || request()->has('class_grade'))
                <a href="{{ route('teacher.students') }}" class="px-3 py-1 bg-gray-200 rounded">Clear</a>
            @endif
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Student</th>
                    <th class="px-4 py-2 text-left">Class/Sec</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($students as $student)
                <tr class="border-b">
                    <td class="px-4 py-2">
                        <div class="font-bold">{{ $student->full_name }}</div>
                        <div class="text-sm text-gray-500">{{ $student->unique_id }}</div>
                    </td>
                    <td class="px-4 py-2">Grade {{ $student->class_grade }} - {{ $student->section ?? 'N/A' }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('teacher.students.health', $student->id) }}" class="text-indigo-600 hover:underline mr-2">Health</a>
                        <a href="{{ route('teacher.students.academic.create', $student->id) }}" class="text-indigo-600 hover:underline mr-2">Add Academic</a>
                        <a href="{{ route('teacher.students.remark.create', $student->id) }}" class="text-indigo-600 hover:underline">Add Remark</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-4 py-4 text-center">No students found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $students->links('pagination::tailwind') }}</div>
    </div>
</div>
@endsection
