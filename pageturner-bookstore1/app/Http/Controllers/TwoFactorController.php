<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Hash;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $google2fa = new Google2FA();

        if ($user->hasTwoFactorEnabled()) {
            // Already enabled - show status
            $recoveryCodes = $user->getRecoveryCodes();
            return view('auth.two-factor-enabled', compact('recoveryCodes'));
        }

        // Generate new secret
        $secret = $google2fa->generateSecretKey();
        
        // Generate QR code URL
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        // Generate QR Code SVG
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);

        return view('auth.two-factor-setup', compact('secret', 'qrCodeSvg'));
    }

    public function enable(Request $request)
    {
        $request->validate([
            'secret' => 'required|string',
            'code' => 'required|numeric|digits:6',
        ]);

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($request->secret, $request->code);

        if (!$valid) {
            return back()->with('error', 'Invalid verification code. Please try again.');
        }

        $user = auth()->user();

        // Generate recovery codes
        $recoveryCodes = $this->generateRecoveryCodes();

        // Enable 2FA
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_secret' => encrypt($request->secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        return redirect()->route('two-factor.show')
            ->with('success', '2FA enabled successfully! Save your recovery codes.')
            ->with('recovery_codes', $recoveryCodes);
    }

    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return back()->with('error', 'Incorrect password.');
        }

        auth()->user()->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
        ]);

        return redirect()->route('profile.edit')
            ->with('success', '2FA disabled successfully!');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = auth()->user();
        
        if (!$user->hasTwoFactorEnabled()) {
            return redirect()->route('dashboard');
        }

        $google2fa = new Google2FA();
        $secret = decrypt($user->two_factor_secret);
        
        $valid = $google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            // Check recovery codes
            $recoveryCodes = $user->getRecoveryCodes();
            
            if (in_array(strtoupper($request->code), array_map('strtoupper', $recoveryCodes))) {
                // Remove used recovery code
                $recoveryCodes = array_diff($recoveryCodes, [strtoupper($request->code)]);
                $user->update([
                    'two_factor_recovery_codes' => encrypt(json_encode(array_values($recoveryCodes))),
                ]);
                
                session(['2fa_verified' => true]);
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Logged in using recovery code. You have ' . count($recoveryCodes) . ' codes remaining.');
            }

            return back()->with('error', 'Invalid verification code or recovery code.');
        }

        session(['2fa_verified' => true]);
        return redirect()->intended(route('dashboard'))
            ->with('success', 'Two-factor authentication verified!');
    }

    public function challenge()
    {
        if (!auth()->check() || !auth()->user()->hasTwoFactorEnabled()) {
            return redirect()->route('login');
        }

        if (session('2fa_verified')) {
            return redirect()->route('dashboard');
        }

        return view('auth.two-factor-challenge');
    }

    private function generateRecoveryCodes()
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(substr(bin2hex(random_bytes(5)), 0, 10));
        }
        return $codes;
    }

    public function regenerateRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return back()->with('error', 'Incorrect password.');
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        auth()->user()->update([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        return back()
            ->with('success', 'Recovery codes regenerated successfully!')
            ->with('recovery_codes', $recoveryCodes);
    }
}