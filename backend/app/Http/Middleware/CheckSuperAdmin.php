<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to verify that the authenticated user is a Super Admin.
 * The Super Admin role is hidden from normal login screens and
 * accessed via a secret URL. This middleware should be applied to
 * all routes under the "super" prefix.
 */
class CheckSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If no user is authenticated or role is not super_admin, abort.
        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Access denied.');
        }


        return $next($request);
    }
}
?>
