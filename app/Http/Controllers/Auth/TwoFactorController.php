<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA code entry page.
     */
    public function show()
    {
        return view('auth.two_factor');
    }

    /**
     * Verify the 2FA code.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        if (!$user) {
            return back()->withErrors(['code' => 'Systeemfout: Gebruiker is niet ingelogd.']);
        }

        $inputCode = trim($request->code);
        $storedCode = trim($user->two_factor_code ?? '');
        $expiresAt = $user->two_factor_expires_at;
        
        // Diagnostic checks
        $isExpired = $expiresAt && $expiresAt->isPast();
        
        if (empty($storedCode)) {
            return back()->withErrors(['code' => 'Debug: Er staat geen code in de database voor deze gebruiker.']);
        }

        if ($storedCode !== $inputCode) {
            return back()->withErrors([
                'code' => "Debug: Mismatch. Ingevoerde code: [$inputCode] vs Opgeslagen code: [$storedCode]"
            ]);
        }

        if ($isExpired) {
            return back()->withErrors([
                'code' => "Debug: Code is verlopen. Expire: " . ($expiresAt ? $expiresAt->toDateTimeString() : 'NULL') . " | Nu: " . now()->toDateTimeString()
            ]);
        }

        // If everything is correct
        $user->clearTwoFactorCode();
        session()->forget('auth.two_factor_pending');
        session()->save();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Log out of the 2FA session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
