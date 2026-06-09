<?php
/* resources/views/superadmin/sections/index.blade.php */
?>
@extends('superadmin.layout')

@section('title','Sections')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold text-white mb-6">Sections</h1>
    <div class="flex items-center gap-4 mb-4">
        <a href="{{ route('super.sections.create') }}" class="inline-block px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded shadow hover:opacity-90 transition">Add New Section</a>
        <a href="{{ route('super.sections.template') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded shadow hover:bg-gray-700 transition">Download Template</a>
        <form action="{{ route('super.sections.upload') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
            @csrf
            <input type="file" name="file" required class="bg-gray-800 text-white p-1.5 rounded text-sm" />
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">Upload CSV</button>
        </form>
    </div>
    <div class="bg-white bg-opacity-10 backdrop-filter backdrop-blur-lg rounded-lg overflow-hidden shadow-lg">
        <table class="w-full table-auto text-left">
            <thead class="bg-white bg-opacity-20">
                <tr>
                    <th class="px-4 py-2 text-white">ID</th>
                    <th class="px-4 py-2 text-white">Class</th>
                    <th class="px-4 py-2 text-white">Name</th>
                    <th class="px-4 py-2 text-white">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sections as $section)
                <tr class="border-b border-white border-opacity-10">
                    <td class="px-4 py-2 text-white">{{ $section->id }}</td>
                    <td class="px-4 py-2 text-white">{{ $section->class->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2 text-white">{{ $section->name }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('super.sections.edit', $section) }}" class="text-indigo-300 hover:underline mr-2">Edit</a>
                        <form action="{{ route('super.sections.destroy', $section) }}" method="POST" class="inline" onsubmit="return confirm('Delete this section?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 ml-2">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-2 text-center text-white">No sections found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4 text-white">
            {{ $sections->links() }}
        </div>
    </div>
</div>
@endsection
