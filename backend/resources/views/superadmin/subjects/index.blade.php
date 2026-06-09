@extends('superadmin.layout')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold text-white mb-6">Subjects</h1>
    <div class="flex items-center gap-4 mb-4">
        <a href="{{ route('super.subjects.create') }}" class="inline-block px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded shadow hover:opacity-90 transition">
            Add New Subject
        </a>
        <a href="{{ route('super.subjects.template') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded shadow hover:bg-gray-700 transition">
            Download Template
        </a>
        <form action="{{ route('super.subjects.upload') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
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
                    <th class="px-4 py-2 text-white">Name</th>
                    <th class="px-4 py-2 text-white">Code</th>
                    <th class="px-4 py-2 text-white">Description</th>
                    <th class="px-4 py-2 text-white">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                <tr class="border-b border-white border-opacity-10">
                    <td class="px-4 py-2 text-white">{{ $subject->id }}</td>
                    <td class="px-4 py-2 text-white">{{ $subject->name }}</td>
                    <td class="px-4 py-2 text-white">{{ $subject->code }}</td>
                    <td class="px-4 py-2 text-white">{{ $subject->description }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('super.subjects.edit', $subject) }}" class="text-indigo-300 hover:underline">Edit</a>
                        <form action="{{ route('super.subjects.destroy', $subject) }}" method="POST" class="inline" onsubmit="return confirm('Delete this subject?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 ml-2">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-2 text-center text-white">No subjects found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4 text-white">
            {{ $subjects->links() }}
        </div>
    </div>
</div>
@endsection
