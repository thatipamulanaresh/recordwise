@extends('layouts.admin')

@section('title', 'Add Academic Record')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Add Academic Record for {{ $student->full_name }}</h2>
    <form method="POST" action="{{ route('teacher.students.academic.store', $student->id) }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700" for="subject">Subject</label>
            <input type="text" name="subject" id="subject" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700" for="score">Score</label>
            <input type="number" name="score" id="score" required step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700" for="max_score">Maximum Score</label>
            <input type="number" name="max_score" id="max_score" required step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>
        <div class="flex items-center space-x-4">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
            <a href="{{ route('teacher.students') }}" class="text-indigo-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
