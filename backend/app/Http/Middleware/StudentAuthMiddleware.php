<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Student;

class StudentAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('student_unique_id')) {
            return redirect()->route('student.login')->withErrors(['unique_id' => 'Please log in with your unique ID first.']);
        }

        $uniqueId = $request->session()->get('student_unique_id');
        $student = Student::withoutGlobalScopes()
            ->where('unique_id', $uniqueId)
            ->where('is_active', 1)
            ->first();

        if (!$student) {
            $request->session()->forget('student_unique_id');
            return redirect()->route('student.login')->withErrors(['unique_id' => 'Invalid or inactive student ID.']);
        }

        // Share student object with views for ease of rendering
        view()->share('current_student', $student);

        return $next($request);
    }
}
