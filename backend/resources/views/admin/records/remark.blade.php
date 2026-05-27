@extends('layouts.admin')

@section('title', 'Add Remark / Achievement')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.students.show', $student->id) }}" class="text-sm font-semibold text-gray-500 hover:text-amber-600 flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Profile
        </a>
    </div>

    <div class="glass-card rounded-3xl p-6 sm:p-10 border-t-4 border-amber-500">
        <div class="mb-8 border-b border-gray-100 pb-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 font-heading tracking-tight">New Remark & Achievement</h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Recording extracurriculars and behavior for <span class="font-bold text-gray-800">{{ $student->full_name }}</span> ({{ $student->unique_id }})</p>
            </div>
        </div>

        <form action="{{ route('admin.remarks.store', $student->id) }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Log Category Details -->
                <div class="space-y-6 md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-amber-500 pl-3">Details & Category</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                            <select name="category" id="category" required class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 py-3">
                                <option value="commendation" {{ old('category') == 'commendation' ? 'selected' : '' }}>Commendation</option>
                                <option value="discipline" {{ old('category') == 'discipline' ? 'selected' : '' }}>Discipline</option>
                                <option value="academic" {{ old('category') == 'academic' ? 'selected' : '' }}>Academic Honor</option>
                                <option value="sports" {{ old('category') == 'sports' ? 'selected' : '' }}>Sports Achievement</option>
                                <option value="co_curricular" {{ old('category') == 'co_curricular' ? 'selected' : '' }}>Co-Curricular</option>
                            </select>
                        </div>

                        <div>
                            <label for="date_of_event" class="block text-sm font-semibold text-gray-700 mb-2">Date of Event *</label>
                            <input type="date" name="date_of_event" id="date_of_event" value="{{ old('date_of_event', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 py-3">
                        </div>

                        <div>
                            <label for="level" class="block text-sm font-semibold text-gray-700 mb-2">Competition / Action Level</label>
                            <select name="level" id="level" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 py-3">
                                <option value="">Select (If applicable)</option>
                                <option value="school" {{ old('level') == 'school' ? 'selected' : '' }}>School Level</option>
                                <option value="district" {{ old('level') == 'district' ? 'selected' : '' }}>District Level</option>
                                <option value="state" {{ old('level') == 'state' ? 'selected' : '' }}>State Level</option>
                                <option value="national" {{ old('level') == 'national' ? 'selected' : '' }}>National Level</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Title -->
                <div class="space-y-6 md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-indigo-500 pl-3">Summary</h3>
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Log Title *</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="e.g. 1st Place in Regional Chess Championship" max="150" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 py-3">
                    </div>
                </div>

                <!-- Description -->
                <div class="space-y-6 md:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-gray-500 pl-3">Detailed Description</h3>
                    
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Comments / Description (Optional)</label>
                        <textarea name="description" id="description" rows="4" placeholder="Elaborate on the achievement or the incident. Include specifics like scores, behavior details, or next steps..." class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 py-3">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.students.show', $student->id) }}" class="px-6 py-3 rounded-xl font-bold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md shadow-amber-200 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    Save Log Entry
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
