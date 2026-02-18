<?php

namespace App\Http\Controllers;

use App\Models\UserSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    /**
     * Display sessions dashboard with stats and active sessions table.
     */
    public function index(Request $request)
    {
        $query = UserSession::with('user');

        // Filter by user
        if ($request->filled('user')) {
            $query->where('user_id', $request->user);
        }

        // Filter by device type
        if ($request->filled('device')) {
            $query->where('device_type', $request->device);
        }

        $sessions = $query->orderByDesc('last_active_at')->get();

        // Stats — compare against UTC since timestamps are stored in UTC
        $utcNow = Carbon::now('UTC');
        $onlineNow = UserSession::where('last_active_at', '>=', $utcNow->copy()->subMinutes(5))->count();
        $todayLogins = UserSession::whereDate('login_at', $utcNow->copy()->startOfDay())->count();
        $activeUsersToday = UserSession::where('last_active_at', '>=', $utcNow->copy()->startOfDay())->distinct('user_id')->count('user_id');
        $totalSessions = UserSession::count();

        // Device breakdown
        $deviceBreakdown = [
            'desktop' => UserSession::where('device_type', 'desktop')->count(),
            'mobile'  => UserSession::where('device_type', 'mobile')->count(),
            'tablet'  => UserSession::where('device_type', 'tablet')->count(),
        ];

        return view('admin.sessions.index', compact(
            'sessions', 'onlineNow', 'todayLogins', 'activeUsersToday',
            'totalSessions', 'deviceBreakdown'
        ));
    }

    /**
     * Terminate a specific session.
     */
    public function terminate($id)
    {
        $session = UserSession::findOrFail($id);

        // Prevent terminating own current session
        if ($session->session_id === session()->getId()) {
            return back()->with('error', 'Cannot terminate your current session.');
        }

        // Delete from Laravel sessions table too
        \DB::table('sessions')->where('id', $session->session_id)->delete();
        $session->delete();

        return back()->with('success', 'Session terminated successfully.');
    }

    /**
     * Terminate all sessions for a specific user.
     */
    public function terminateUser($userId)
    {
        $currentSessionId = session()->getId();
        $sessions = UserSession::where('user_id', $userId)
            ->where('session_id', '!=', $currentSessionId)
            ->get();

        foreach ($sessions as $session) {
            \DB::table('sessions')->where('id', $session->session_id)->delete();
            $session->delete();
        }

        return back()->with('success', "Terminated {$sessions->count()} session(s) for user.");
    }

    /**
     * Terminate all sessions except the current one.
     */
    public function terminateAllOthers()
    {
        $currentSessionId = session()->getId();
        $sessions = UserSession::where('session_id', '!=', $currentSessionId)->get();

        foreach ($sessions as $session) {
            \DB::table('sessions')->where('id', $session->session_id)->delete();
            $session->delete();
        }

        return back()->with('success', "Terminated {$sessions->count()} session(s).");
    }

    /**
     * Manual cleanup of inactive sessions.
     */
    public function cleanup(Request $request)
    {
        $days = $request->input('days', 7);

        Artisan::call('sessions:cleanup', ['--days' => $days]);

        return back()->with('success', Artisan::output());
    }
}
