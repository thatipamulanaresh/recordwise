@extends('layouts.admin')

@section('title', 'Add Health Record')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.students.show', $student->id) }}" class="text-sm font-semibold text-gray-500 hover:text-emerald-600 flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Profile
        </a>
    </div>

    <div class="glass-card rounded-3xl p-6 sm:p-10 border-t-4 border-emerald-500">
        <div class="mb-8 border-b border-gray-100 pb-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 font-heading tracking-tight">New Medical Log</h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Recording checkup details for <span class="font-bold text-gray-800">{{ $student->full_name }}</span> ({{ $student->unique_id }})</p>
            </div>
        </div>

        <form action="{{ route('admin.health.store', $student->id) }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Core Vitals -->
                <div class="space-y-6 md:col-span-2">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-indigo-500 pl-3">General Vitals</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="hospital_visit_date" class="block text-sm font-semibold text-gray-700 mb-2">Checkup Date *</label>
                            <input type="date" name="hospital_visit_date" id="hospital_visit_date" value="{{ old('hospital_visit_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                        </div>

                        <div>
                            <label for="height_cm" class="block text-sm font-semibold text-gray-700 mb-2">Height (cm)</label>
                            <input type="number" step="0.1" name="height_cm" id="height_cm" value="{{ old('height_cm') }}" min="50" max="250" placeholder="e.g. 150" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                        </div>

                        <div>
                            <label for="weight_kg" class="block text-sm font-semibold text-gray-700 mb-2">Weight (kg)</label>
                            <input type="number" step="0.1" name="weight_kg" id="weight_kg" value="{{ old('weight_kg') }}" min="5" max="200" placeholder="e.g. 45" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                        </div>
                    </div>
                </div>

                <!-- Vision & Hearing -->
                <div class="space-y-6">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-amber-500 pl-3">Vision (Snellen Scale)</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="vision_left" class="block text-sm font-semibold text-gray-700 mb-2">Left Eye</label>
                            <select name="vision_left" id="vision_left" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                                <option value="">Select</option>
                                @foreach(['6/6', '6/9', '6/12', '6/18', '6/24', '6/36', '6/60', 'impaired'] as $v)
                                    <option value="{{ $v }}" {{ old('vision_left') == $v ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="vision_right" class="block text-sm font-semibold text-gray-700 mb-2">Right Eye</label>
                            <select name="vision_right" id="vision_right" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                                <option value="">Select</option>
                                @foreach(['6/6', '6/9', '6/12', '6/18', '6/24', '6/36', '6/60', 'impaired'] as $v)
                                    <option value="{{ $v }}" {{ old('vision_right') == $v ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-violet-500 pl-3">Hearing Assessment</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="hearing_left" class="block text-sm font-semibold text-gray-700 mb-2">Left Ear</label>
                            <select name="hearing_left" id="hearing_left" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                                <option value="">Select</option>
                                @foreach(['normal', 'mild_loss', 'moderate_loss', 'severe_loss'] as $h)
                                    <option value="{{ $h }}" {{ old('hearing_left') == $h ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $h)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="hearing_right" class="block text-sm font-semibold text-gray-700 mb-2">Right Ear</label>
                            <select name="hearing_right" id="hearing_right" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                                <option value="">Select</option>
                                @foreach(['normal', 'mild_loss', 'moderate_loss', 'severe_loss'] as $h)
                                    <option value="{{ $h }}" {{ old('hearing_right') == $h ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $h)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Dental & Blood -->
                <div class="space-y-6 md:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-rose-500 pl-3">Other Diagnostics</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="dental_status" class="block text-sm font-semibold text-gray-700 mb-2">Dental Health</label>
                            <select name="dental_status" id="dental_status" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                                <option value="">Select</option>
                                @foreach(['healthy', 'cavities', 'treated', 'referred'] as $d)
                                    <option value="{{ $d }}" {{ old('dental_status') == $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="blood_group" class="block text-sm font-semibold text-gray-700 mb-2">Blood Group</label>
                            <select name="blood_group" id="blood_group" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">
                                <option value="">Select</option>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $b)
                                    <option value="{{ $b }}" {{ old('blood_group') == $b ? 'selected' : '' }}>{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="space-y-6 md:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 font-heading border-l-4 border-gray-500 pl-3">Medical Notes</h3>
                    
                    <div>
                        <label for="medical_notes" class="block text-sm font-semibold text-gray-700 mb-2">Physician Remarks (Optional)</label>
                        <textarea name="medical_notes" id="medical_notes" rows="3" placeholder="Any allergies, chronic conditions, or general observations..." class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 py-3">{{ old('medical_notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.students.show', $student->id) }}" class="px-6 py-3 rounded-xl font-bold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-200 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    Save Health Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
