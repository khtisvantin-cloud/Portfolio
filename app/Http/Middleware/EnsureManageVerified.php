<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureManageVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminEmail = strtolower((string) config('portfolio.admin_email'));
        $verifiedEmail = strtolower((string) $request->session()->get('manage_verified_email', ''));
        $verifiedAt = (int) $request->session()->get('manage_verified_at', 0);
        $ttlSeconds = ((int) config('portfolio.session_ttl_minutes', 120)) * 60;

        $isValid = $adminEmail !== ''
            && $verifiedEmail === $adminEmail
            && $verifiedAt > 0
            && (now()->timestamp - $verifiedAt) < $ttlSeconds;

        if ($isValid) {
            return $next($request);
        }

        $request->session()->forget(['manage_verified_email', 'manage_verified_at']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Gmail verification is required to manage portfolio content.',
            ], 403);
        }

        return redirect()
            ->route('manage.verify.show')
            ->with('verify_notice', 'Please verify your Gmail code before managing About & Skills.');
    }
}
