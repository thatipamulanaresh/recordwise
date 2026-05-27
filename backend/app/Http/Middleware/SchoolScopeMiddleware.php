<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Student;

class SchoolScopeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (in_array($user->role, ['school_admin', 'admin', 'health_partner', 'teacher'])) {
            $studentId = $request->route('id') ?? $request->route('student');

            if ($studentId) {
                if ($studentId instanceof Student) {
                    $student = $studentId;
                } else {
                    $student = Student::withoutGlobalScopes()->find($studentId);
                }

                if ($student && $student->school_id !== $user->school_id) {
                    abort(403, 'Unauthorized access to student record in another school.');
                }
            }
        }

        return $next($request);
    }
}
