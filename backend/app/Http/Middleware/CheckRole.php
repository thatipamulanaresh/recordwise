<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roles  Comma‑separated list of allowed roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $roles)
    {
        \Log::info('CheckRole: Auth::check=' . (\Auth::check() ? 'true' : 'false') . ', user_id=' . (\Auth::id() ?? 'null') . ', role=' . (\Auth::check() ? \Auth::user()->role : 'null'));
        if (!\Auth::check()) {
            abort(403, 'Unauthorized.');
        }

        $allowed = array_map('trim', explode(',', $roles));
        $userRole = Auth::user()->role;
        \Log::info('CheckRole: Allowed=' . implode('|', $allowed) . ', userRole=' . $userRole);
        if (!in_array($userRole, $allowed)) {
            if (request()->expectsJson()) {
                return response()->json(['error' => 'Unauthorized.'], 403);
            }
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
?>
