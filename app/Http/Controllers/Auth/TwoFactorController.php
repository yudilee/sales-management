<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\UserSession;
use App\Models\ActivityLog;

class TwoFactorController extends Controller
{
    protected TwoFactorService $twoFactor;

    public function __construct(TwoFactorService $twoFactor)
    {
        $this->twoFactor = $twoFactor;
    }

    /**
     * Show the 2FA setup page with QR code.
     */
    public function setup()
    {
        $user = Auth::user();

        // Generate a new secret if one doesn't exist or 2FA isn't confirmed yet
        if (!$user->two_factor_secret || !$user->two_factor_confirmed_at) {
            $secret = $this->twoFactor->generateSecretKey();
            $user->two_factor_secret = encrypt($secret);
            $user->save();
        } else {
            $secret = decrypt($user->two_factor_secret);
        }

        $uri = $this->twoFactor->getProvisioningUri(
            $secret,
            $user->emailname ?? $user->username
        );

        $qrCode = $this->twoFactor->generateQrCodeSvg($uri);

        return view('profile.partials.two-factor-setup', [
            'secret' => $secret,
            'qrCode' => $qrCode,
            'enabled' => (bool) $user->two_factor_confirmed_at,
            'recoveryCodes' => $user->two_factor_recovery_codes 
                ? json_decode(decrypt($user->two_factor_recovery_codes), true) 
                : [],
        ]);
    }

    /**
     * Enable 2FA after verifying the code.
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $secret = decrypt($user->two_factor_secret);

        if (!$this->twoFactor->verifyCode($secret, $request->code)) {
            return back()->withErrors(['code' => 'The verification code is invalid. Please try again.']);
        }

        $recoveryCodes = $this->twoFactor->generateRecoveryCodes();

        $user->two_factor_confirmed_at = now();
        $user->two_factor_recovery_codes = encrypt(json_encode($recoveryCodes));
        $user->save();

        return back()->with('two_factor_recovery_codes', $recoveryCodes)
                     ->with('status', 'two-factor-enabled');
    }

    /**
     * Disable 2FA.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        // Verify password (check against legacy md5 password)
        $inputHash = md5($request->password);
        if ($inputHash !== $user->mpaswrd) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        return back()->with('status', 'two-factor-disabled');
    }

    /**
     * Show the 2FA challenge page (during login).
     */
    public function challenge()
    {
        if (!session('login.id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify the 2FA code during login.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'nullable|string',
            'recovery_code' => 'nullable|string',
        ]);

        $userId = session('login.id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Try TOTP code first
        if ($request->filled('code')) {
            $secret = decrypt($user->two_factor_secret);
            if (!$this->twoFactor->verifyCode($secret, $request->code)) {
                return back()->withErrors(['code' => 'The verification code is invalid.']);
            }
        }
        // Try recovery code
        elseif ($request->filled('recovery_code')) {
            $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
            $inputCode = $request->recovery_code;

            if (!in_array($inputCode, $recoveryCodes)) {
                return back()->withErrors(['recovery_code' => 'The recovery code is invalid.']);
            }

            // Remove used recovery code
            $recoveryCodes = array_values(array_diff($recoveryCodes, [$inputCode]));
            $user->two_factor_recovery_codes = encrypt(json_encode($recoveryCodes));
            $user->save();
        } else {
            return back()->withErrors(['code' => 'Please enter a verification code or recovery code.']);
        }

        // Complete login
        session()->forget('login.id');
        session()->forget('login.remember');
        Auth::login($user, session('login.remember', false));
        $request->session()->regenerate();

        // Record the session
        UserSession::recordLogin();
        $request->session()->put('_session_registered', true);

        try {
            ActivityLog::log('login', 'User logged in (2FA verified)');
        } catch (\Exception $e) {
            // Silently fail
        }

        return redirect()->intended(route('dashboard'));
    }
}
