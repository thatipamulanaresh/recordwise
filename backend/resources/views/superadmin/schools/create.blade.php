@extends('superadmin.layout')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold text-white mb-6">Add New School</h1>
    <div class="bg-white bg-opacity-10 backdrop-filter backdrop-blur-lg rounded-lg shadow-lg p-6 max-w-2xl">
        <form action="{{ route('super.schools.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-white mb-2">School Name</label>
                <input type="text" name="name" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">School Code</label>
                <input type="text" name="code" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Address</label>
                <textarea name="address" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Principal Name</label>
                <input type="text" name="principal_name" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Phone</label>
                <input type="text" name="phone" class="w-full p-2 rounded bg-gray-800 text-white border border-gray-600 focus:outline-none focus:border-indigo-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
            <a href="{{ route('super.schools.index') }}" class="ml-4 text-gray-400 hover:text-white">Cancel</a>
        </form>
    </div>
</div>
@endsection
