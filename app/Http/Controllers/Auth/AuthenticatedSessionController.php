<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use App\Models\UserSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        
        // check if user has 2fa enabled
        $user = Auth::user();
        if ($user->hasTwoFactorEnabled()) {
            Auth::logout(); // Log out to prevent full access
            $request->session()->put('login.id', $user->id);
            $request->session()->put('login.remember', $request->boolean('remember'));
            
            return redirect()->route('two-factor.challenge');
        }

        // Record the session and log the login
        UserSession::recordLogin();
        $request->session()->put('_session_registered', true);
        
        try {
            ActivityLog::log('login', 'User logged in');
        } catch (\Exception $e) {
            // Silently fail logging if it breaks login
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Clean up session record and log before logout
        $sessionId = session()->getId();
        UserSession::where('session_id', $sessionId)->delete();
        ActivityLog::log('logout', 'User logged out');

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
