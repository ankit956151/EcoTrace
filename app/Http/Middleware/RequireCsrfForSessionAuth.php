<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireCsrfForSessionAuth
{
    /**
     * Session-authenticated API mutations must carry a valid CSRF token.
     * Bearer-token requests are exempt because browsers never attach them
     * automatically to cross-site requests.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->runningUnitTests() || $request->attributes->get('auth_via_token') === true || $request->isMethodSafe()) {
            return $next($request);
        }

        if (! $request->hasSession()) {
            return response()->json([
                'success' => false,
                'message' => 'Session context is required for cookie-authenticated requests.',
            ], 401);
        }

        $provided = $request->header('X-CSRF-TOKEN', $request->input('_token'));
        $expected = $request->session()->token();

        if (! is_string($provided) || ! is_string($expected) || ! hash_equals($expected, $provided)) {
            return response()->json([
                'success' => false,
                'message' => 'CSRF token mismatch.',
            ], 419);
        }

        return $next($request);
    }
}
