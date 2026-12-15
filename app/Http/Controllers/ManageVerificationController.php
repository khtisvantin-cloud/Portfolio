<?php

namespace App\Http\Controllers;

use App\Mail\ManageVerificationCodeMail;
use App\Support\PortfolioData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ManageVerificationController extends Controller
{
    /**
     * Show the Gmail OTP verification page.
     */
    public function show(Request $request): View|RedirectResponse
    {
        if ($this->isSessionVerified($request)) {
            return redirect()->route('portfolio.manage');
        }

        return view('portfolio.verify-manage', [
            'portfolio' => PortfolioData::all(),
            'adminEmail' => (string) config('portfolio.admin_email'),
            'activeNav' => 'manage',
        ]);
    }

    /**
     * Generate and send a 6-digit verification code to the configured Gmail address.
     */
    public function sendCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        $submittedEmail = strtolower(trim($validated['email']));
        $adminEmail = strtolower(trim((string) config('portfolio.admin_email')));

        if ($submittedEmail !== $adminEmail) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'This Gmail address is not authorized to manage this portfolio.',
                ]);
        }

        $code = (string) random_int(100000, 999999);
        $ttlMinutes = (int) config('portfolio.otp_ttl_minutes', 10);

        Cache::put(
            $this->otpCacheKey($adminEmail),
            [
                'hash' => Hash::make($code),
                'sent_at' => now()->timestamp,
            ],
            now()->addMinutes($ttlMinutes)
        );

        Mail::to($adminEmail)->send(new ManageVerificationCodeMail($code, $ttlMinutes));

        return redirect()
            ->route('manage.verify.show')
            ->with('code_sent', true)
            ->with('verify_email', $adminEmail)
            ->with('status_success', "A 6-digit verification code has been sent to {$adminEmail}.");
    }

    /**
     * Verify the 6-digit Gmail OTP code and unlock the management studio.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Please enter the 6-digit verification code.',
            'code.digits' => 'The verification code must be exactly 6 digits.',
        ]);

        $submittedEmail = strtolower(trim($validated['email']));
        $adminEmail = strtolower(trim((string) config('portfolio.admin_email')));

        if ($submittedEmail !== $adminEmail) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Unauthorized Gmail address.']);
        }

        $cached = Cache::get($this->otpCacheKey($adminEmail));

        if (! is_array($cached) || ! isset($cached['hash']) || ! Hash::check($validated['code'], (string) $cached['hash'])) {
            return back()
                ->withInput(['email' => $adminEmail])
                ->with('code_sent', true)
                ->withErrors(['code' => 'Invalid or expired verification code. Please request a new code.']);
        }

        Cache::forget($this->otpCacheKey($adminEmail));

        $request->session()->regenerate();
        $request->session()->put([
            'manage_verified_email' => $adminEmail,
            'manage_verified_at' => now()->timestamp,
        ]);

        return redirect()
            ->route('portfolio.manage')
            ->with('status_success', 'Gmail verified! You can now manage About & Skills.');
    }

    /**
     * Lock the management studio session.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['manage_verified_email', 'manage_verified_at']);

        return redirect()
            ->route('portfolio.home')
            ->with('contact_success', 'Portfolio Studio locked.');
    }

    private function isSessionVerified(Request $request): bool
    {
        $adminEmail = strtolower((string) config('portfolio.admin_email'));
        $verifiedEmail = strtolower((string) $request->session()->get('manage_verified_email', ''));
        $verifiedAt = (int) $request->session()->get('manage_verified_at', 0);
        $ttlSeconds = ((int) config('portfolio.session_ttl_minutes', 120)) * 60;

        return $adminEmail !== ''
            && $verifiedEmail === $adminEmail
            && $verifiedAt > 0
            && (now()->timestamp - $verifiedAt) < $ttlSeconds;
    }

    private function otpCacheKey(string $email): string
    {
        return 'manage_otp:'.hash('sha256', $email);
    }
}
