@extends('superadmin.layout')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold text-white mb-6">Edit Class</h1>
    <div class="bg-white bg-opacity-10 backdrop-filter backdrop-blur-lg rounded-lg shadow-lg p-6 max-w-2xl">
        <form action="{{ route('super.classes.update', $class) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-white mb-2">School</label>
                <select name="school_id" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500" required>
                    <option value="">Select School</option>
                    @foreach($schools as $id => $name)
                        <option value="{{ $id }}" {{ $class->school_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Class Name</label>
                <input type="text" name="name" value="{{ $class->name }}" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Class Code</label>
                <input type="text" name="code" value="{{ $class->code }}" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Update</button>
            <a href="{{ route('super.classes.index') }}" class="ml-4 text-gray-400 hover:text-white">Cancel</a>
        </form>
    </div>
</div>
@endsection
