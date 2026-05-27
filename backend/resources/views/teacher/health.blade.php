@extends('layouts.admin')

@section('title', 'Health Summary')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Health Summary for {{ $student->full_name }}</h2>
    <p class="text-sm text-gray-600 mb-2">Student ID: {{ $student->unique_id }}</p>
    @if($student->healthRecords->isEmpty())
        <p class="text-gray-500">No health records found.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Visit Date</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Height</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Weight</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">BMI</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($student->healthRecords as $record)
                    <tr>
                        <td class="px-4 py-2">{{ $record->visit_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-2">{{ $record->height }} cm</td>
                        <td class="px-4 py-2">{{ $record->weight }} kg</td>
                        <td class="px-4 py-2">{{ $record->bmi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <div class="mt-6">
        <a href="{{ route('teacher.students') }}" class="text-indigo-600 hover:underline">← Back to student list</a>
    </div>
</div>
@endsection
