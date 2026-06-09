@extends('superadmin.layout')

@section('content')
<div class="card">
    <h2 class="text-xl font-semibold mb-4">Schools</h2>
    <a href="{{ route('super.schools.create') }}" class="btn mb-3">Add New School</a>
    <a href="{{ route('super.schools.template') }}" class="btn accent mb-3 ml-2">Download Template</a>
    <form action="{{ route('super.schools.upload') }}" method="POST" enctype="multipart/form-data" class="inline-block ml-2">
        @csrf
        <input type="file" name="file" required class="bg-gray-800 text-white p-1 rounded" />
        <button type="submit" class="btn">Upload</button>
    </form>
    <table class="mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Code</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schools as $school)
            <tr>
                <td>{{ $school->id }}</td>
                <td>{{ $school->name }}</td>
                <td>{{ $school->code }}</td>
                <td>{{ $school->address }}</td>
                <td>
                    <a href="{{ route('super.schools.edit', $school) }}" class="btn accent text-sm">Edit</a>
                    <form action="{{ route('super.schools.destroy', $school) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn text-sm" onclick="return confirm('Delete this school?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $schools->links() }}
</div>
@endsection
