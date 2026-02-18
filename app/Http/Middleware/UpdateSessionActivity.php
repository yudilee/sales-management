<?php

namespace App\Http\Middleware;

use App\Models\UserSession;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UpdateSessionActivity
{
    /**
     * Handle an incoming request.
     * Updates last_active_at (throttled to 1 min) and validates session still exists.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $sessionId = session()->getId();
            $session = UserSession::where('session_id', $sessionId)->first();
            $utcNow = Carbon::now('UTC')->toDateTimeString();

            if ($session) {
                // Mark this session as registered
                if (!$request->session()->has('_session_registered')) {
                    $request->session()->put('_session_registered', true);
                }

                // Throttle updates to once per minute
                $lastActive = $session->getRawOriginal('last_active_at');
                if (!$lastActive || Carbon::parse($utcNow)->diffInSeconds(Carbon::parse($lastActive, 'UTC')) >= 60) {
                    $session->update(['last_active_at' => $utcNow]);
                }
            } elseif ($request->session()->has('_session_registered')) {
                // Session was previously registered but now deleted — terminated remotely
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('status', 'Your session was terminated by an administrator.');
            } else {
                // Self-healing: create session record if missing (e.g. after DB cleanup)
                UserSession::recordLogin();
                $request->session()->put('_session_registered', true);
            }
        }

        return $next($request);
    }
}


