<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('student_unique_id')) {
            return $next($request);
        }
        // If not authenticated as student, redirect to the static login page
        return redirect('/login')->with('error', 'Please login as student.');
    }
}
