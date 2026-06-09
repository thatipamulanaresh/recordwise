@extends('superadmin.layout')

@section('content')
<div class="card">
    <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Welcome, Super Admin!</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 8px; text-align: center;">
            <h3 style="margin-bottom: 0.5rem;">Schools</h3>
            <p style="font-size: 0.9rem; color: #aaa; margin-bottom: 1rem;">Manage schools & bulk upload</p>
            <a href="{{ route('super.schools.index') }}" class="btn">View Schools</a>
        </div>
        <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 8px; text-align: center;">
            <h3 style="margin-bottom: 0.5rem;">Classes</h3>
            <p style="font-size: 0.9rem; color: #aaa; margin-bottom: 1rem;">Create, edit and upload classes</p>
            <a href="{{ route('super.classes.index') }}" class="btn accent">View Classes</a>
        </div>
        <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 8px; text-align: center;">
            <h3 style="margin-bottom: 0.5rem;">Sections</h3>
            <p style="font-size: 0.9rem; color: #aaa; margin-bottom: 1rem;">Manage sections & bulk upload</p>
            <a href="{{ route('super.sections.index') }}" class="btn">View Sections</a>
        </div>
        <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 8px; text-align: center;">
            <h3 style="margin-bottom: 0.5rem;">Subjects</h3>
            <p style="font-size: 0.9rem; color: #aaa; margin-bottom: 1rem;">Manage subjects & bulk upload</p>
            <a href="{{ route('super.subjects.index') }}" class="btn accent">View Subjects</a>
        </div>
    </div>
    
    <div style="text-align: center;">
        <a href="{{ route('super.dashboard') }}" class="btn" style="background: #374151;">Refresh Dashboard</a>
    </div>
</div>
@endsection
