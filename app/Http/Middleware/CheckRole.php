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
     * Usage: ->middleware('role:supervisor') or ->middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $requiredLevel = match ($role) {
            'salesman'    => 4,
            'supervisor'  => 7,
            'admin'       => 8,
            'superadmin'  => 9,
            default       => 99, // deny unknown roles
        };

        if ($user->mlevel < $requiredLevel) {
            abort(403, 'Unauthorized. Requires ' . ucfirst($role) . ' access.');
        }

        return $next($request);
    }
}
