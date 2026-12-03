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
        
        // Diagnostic checks (Internal)
        $isExpired = $expiresAt && $expiresAt->isPast();
        
        if (empty($storedCode)) {
            return back()->withErrors(['code' => 'Er is een fout opgetreden bij de verificatie. Probeer het opnieuw.']);
        }

        if ($storedCode !== $inputCode) {
            return back()->withErrors(['code' => 'De ingevoerde code is ongeldig.']);
        }

        if ($isExpired) {
            return back()->withErrors(['code' => 'De code is verlopen. Verzoek een nieuwe code.']);
        }

        // If everything is correct
        $user->clearTwoFactorCode();
        session()->forget('auth.two_factor_pending');
        session()->save();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Resend the 2FA code to the user's email.
     */
    public function resend(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return back()->withErrors(['code' => 'Systeemfout: Gebruiker is niet ingelogd.']);
        }

        // Generate a new code and notify the user
        $user->generateTwoFactorCode();
        $user->notify(new \App\Notifications\TwoFactorCodeNotification());

        return back()->with('status', 'Een nieuwe verificatiecode is naar uw e-mail verzonden.');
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
