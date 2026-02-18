<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class UserSession extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'platform',
        'login_at',
        'last_active_at',
    ];

    protected $casts = [
        // Don't cast - we handle timezone conversion manually in accessors
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get login_at: stored as UTC, converted to app timezone for display.
     */
    public function getLoginAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value, 'UTC')->setTimezone(config('app.timezone')) : null;
    }

    /**
     * Get last_active_at: stored as UTC, converted to app timezone for display.
     */
    public function getLastActiveAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value, 'UTC')->setTimezone(config('app.timezone')) : null;
    }

    /**
     * Record a login session for the current user.
     * Always stores timestamps in UTC regardless of app timezone.
     */
    public static function recordLogin(): void
    {
        $user = Auth::user();
        if (!$user) return;

        $userAgent = Request::userAgent() ?? '';
        $parsed = static::parseUserAgent($userAgent);

        static::updateOrCreate(
            ['session_id' => session()->getId()],
            [
                'user_id' => $user->id,
                'ip_address' => Request::ip(),
                'user_agent' => $userAgent,
                'device_type' => $parsed['device_type'],
                'browser' => $parsed['browser'],
                'platform' => $parsed['platform'],
                'login_at' => Carbon::now('UTC')->toDateTimeString(),
                'last_active_at' => Carbon::now('UTC')->toDateTimeString(),
            ]
        );
    }

    /**
     * Parse user agent string to extract device, browser, and platform info.
     */
    public static function parseUserAgent(string $userAgent): array
    {
        $device_type = 'desktop';
        if (preg_match('/Mobile|Android.*Mobile|iPhone|iPod/i', $userAgent)) {
            $device_type = 'mobile';
        } elseif (preg_match('/iPad|Android(?!.*Mobile)|Tablet/i', $userAgent)) {
            $device_type = 'tablet';
        }

        $browser = 'Unknown';
        if (preg_match('/Edg\//i', $userAgent)) $browser = 'Edge';
        elseif (preg_match('/OPR\//i', $userAgent)) $browser = 'Opera';
        elseif (preg_match('/Chrome\//i', $userAgent)) $browser = 'Chrome';
        elseif (preg_match('/Firefox\//i', $userAgent)) $browser = 'Firefox';
        elseif (preg_match('/Safari\//i', $userAgent) && !preg_match('/Chrome/i', $userAgent)) $browser = 'Safari';
        elseif (preg_match('/MSIE|Trident/i', $userAgent)) $browser = 'IE';

        $platform = 'Unknown';
        if (preg_match('/Windows/i', $userAgent)) $platform = 'Windows';
        elseif (preg_match('/Macintosh|Mac OS/i', $userAgent)) $platform = 'macOS';
        elseif (preg_match('/Linux/i', $userAgent)) $platform = 'Linux';
        elseif (preg_match('/iPhone|iPad|iPod/i', $userAgent)) $platform = 'iOS';
        elseif (preg_match('/Android/i', $userAgent)) $platform = 'Android';

        return compact('device_type', 'browser', 'platform');
    }
}

