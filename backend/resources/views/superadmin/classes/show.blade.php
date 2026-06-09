@extends('superadmin.layout')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold text-white mb-6">Class Details</h1>
    <div class="bg-white bg-opacity-10 backdrop-filter backdrop-blur-lg rounded-lg overflow-hidden shadow-lg p-6">
        <table class="w-full table-auto text-left">
            <tbody>
                <tr class="border-b border-white border-opacity-10">
                    <th class="px-4 py-2 text-white">ID</th>
                    <td class="px-4 py-2 text-white">{{ $class->id }}</td>
                </tr>
                <tr class="border-b border-white border-opacity-10">
                    <th class="px-4 py-2 text-white">School</th>
                    <td class="px-4 py-2 text-white">{{ optional($class->school)->name ?? 'N/A' }}</td>
                </tr>
                <tr class="border-b border-white border-opacity-10">
                    <th class="px-4 py-2 text-white">Name</th>
                    <td class="px-4 py-2 text-white">{{ $class->name }}</td>
                </tr>
                <tr class="border-b border-white border-opacity-10">
                    <th class="px-4 py-2 text-white">Code</th>
                    <td class="px-4 py-2 text-white">{{ $class->code }}</td>
                </tr>
                <tr class="border-b border-white border-opacity-10">
                    <th class="px-4 py-2 text-white">Class Teacher</th>
                    <td class="px-4 py-2 text-white">{{ optional($class->classTeacher)->name ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('super.classes.edit', $class) }}" class="btn">Edit</a>
            <form action="{{ route('super.classes.destroy', $class) }}" method="POST" class="inline" onsubmit="return confirm('Delete this class?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn accent">Delete</button>
            </form>
            <a href="{{ route('super.classes.index') }}" class="btn">Back to List</a>
        </div>
    </div>
</div>
@endsection
