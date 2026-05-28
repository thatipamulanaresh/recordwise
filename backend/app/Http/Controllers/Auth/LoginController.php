<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\Student;
use App\Models\User;

class LoginController extends Controller
{
    public function showForm()
    {
        // Redirect to the lightweight static login page
        return redirect('frontend/login.html');
    }

    public function login(Request $request)
    {
        $loginType = $request->input('login_type', 'staff');

        if ($loginType === 'student') {
            return $this->handleStudentLogin($request);
        }

        return $this->handleStaffLogin($request);
    }

    protected function handleStudentLogin(Request $request)
    {
        $request->validate([
            'unique_id' => 'required|string',
        ]);

        $ip = $request->ip();
        $key = 'student-login:' . $ip;

        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json(['message' => "Too many login attempts. Please try again in {$seconds} seconds."], 429);
        }

        RateLimiter::hit($key, 60);

        // Find the student by unique_id and ensure they are active
        $student = Student::withoutGlobalScopes()
            ->where('unique_id', $request->input('unique_id'))
            ->where('is_active', 1)
            ->first();

        if (!$student) {
            return response()->json([
                'message' => 'The provided unique ID does not match our records or is inactive.',
                'errors' => ['unique_id' => ['Invalid unique ID']]
            ], 422);
        }

        // Successful login
        RateLimiter::clear($key);
        session(['student_unique_id' => $student->unique_id]);
        return response()->json(['redirect' => url('/student/profile')]);

    }

    protected function handleStaffLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['message' => 'Your account is currently suspended.', 'errors' => ['email' => ['Your account is currently suspended.']]], 403);
                }
                return back()->withErrors([
                    'email' => 'Your account is currently suspended.',
                ]);
            }

            // Successful login – regenerate session
            $request->session()->regenerate();
            // Return JSON for SPA requests, otherwise normal redirect (sets cookie)
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['redirect' => route('admin.dashboard')]);
            }
            return redirect()->intended(route('admin.dashboard'));

        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'The provided credentials do not match our records.', 'errors' => ['email' => ['The provided credentials do not match our records.']]], 401);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    protected function redirectUserByRole(User $user, Request $request = null)
    {
        $redirectUrl = url('/');
        if (in_array($user->role, ['school_admin', 'admin', 'health_partner', 'teacher', 'super_admin'])) {
            $redirectUrl = route('admin.dashboard');
        } elseif ($user->role === 'district_officer') {
            $redirectUrl = route('officer.dashboard');
        }

        // Always respond with JSON so the SPA can handle navigation
        return response()->json(['redirect' => $redirectUrl]);
    }

    public function logout(Request $request)
    {
        if (session()->has('student_unique_id')) {
            session()->forget('student_unique_id');
            return redirect()->route('login')->with('success', 'Logged out successfully.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
