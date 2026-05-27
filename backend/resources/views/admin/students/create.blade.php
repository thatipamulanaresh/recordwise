@extends('layouts.admin')

@section('title', 'Register New Student')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.students.index') }}" class="text-sm font-semibold text-gray-500 hover:text-indigo-600 flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Directory
        </a>
    </div>

    <div class="glass-card rounded-3xl p-6 sm:p-10">
        <div class="mb-8 border-b border-gray-100 pb-6">
            <h2 class="text-2xl font-extrabold text-gray-900 font-heading tracking-tight">Student Registration Form</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Enroll a new student to the district registry. A Unique ID will be generated automatically upon submission.</p>
        </div>

        <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Personal Details -->
                <div class="space-y-6 md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-indigo-500 pl-3">Personal Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="full_name" class="block text-sm font-semibold text-gray-700 mb-2">Full Legal Name *</label>
                            <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>

                        <div>
                            <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth *</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" required class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">Gender *</label>
                            <select name="gender" id="gender" required class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="photo" class="block text-sm font-semibold text-gray-700 mb-2">Profile Photo <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="file" name="photo" id="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        </div>
                    </div>
                </div>

                <!-- Academic Details -->
                <div class="space-y-6 md:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-violet-500 pl-3">Academic Placement</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="class_grade" class="block text-sm font-semibold text-gray-700 mb-2">Class / Grade *</label>
                            <input type="text" name="class_grade" id="class_grade" value="{{ old('class_grade') }}" placeholder="e.g. 10" required class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>

                        <div>
                            <label for="section" class="block text-sm font-semibold text-gray-700 mb-2">Section <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="text" name="section" id="section" value="{{ old('section') }}" placeholder="e.g. A" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>
                    </div>
                </div>

                <!-- Guardian Details -->
                <div class="space-y-6 md:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-emerald-500 pl-3">Guardian Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="guardian_name" class="block text-sm font-semibold text-gray-700 mb-2">Guardian Name <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="text" name="guardian_name" id="guardian_name" value="{{ old('guardian_name') }}" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>

                        <div>
                            <label for="guardian_email" class="block text-sm font-semibold text-gray-700 mb-2">Guardian Email <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="email" name="guardian_email" id="guardian_email" value="{{ old('guardian_email') }}" placeholder="For portal access" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>

                        <div>
                            <label for="guardian_phone" class="block text-sm font-semibold text-gray-700 mb-2">Guardian Phone <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="text" name="guardian_phone" id="guardian_phone" value="{{ old('guardian_phone') }}" placeholder="10-digit number" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.students.index') }}" class="px-6 py-3 rounded-xl font-bold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-200 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    Register Student
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
