<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Authenticate API requests using a Bearer token, falling back to the
     * web session for same-origin browser calls. Always returns JSON.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Guarantee JSON negotiation so validation/auth failures never redirect.
        $request->headers->set('Accept', 'application/json');

        $bearerToken = $request->bearerToken();

        if (is_string($bearerToken) && $bearerToken !== '') {
            $user = User::where('api_token', hash('sha256', $bearerToken))->first();

            if (! $user) {
                return $this->fail('Invalid authentication token provided.', 401);
            }

            if ($user->status !== 'active') {
                return $this->fail('User account is deactivated or pending verification.', 403);
            }

            if ($user->api_token_expires_at && $user->api_token_expires_at->isPast()) {
                return $this->fail('Authentication token has expired. Please log in again.', 401);
            }

            Auth::setUser($user);
            $request->attributes->set('auth_via_token', true);

            return $next($request);
        }

        // No Bearer token: allow same-origin session auth (web pages calling the API).
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->status !== 'active') {
                return $this->fail('User account is deactivated or pending verification.', 403);
            }

            $request->attributes->set('auth_via_token', false);

            return $next($request);
        }

        return $this->fail('Unauthenticated. A Bearer token or authenticated session is required.', 401);
    }

    protected function fail(string $message, int $status): Response
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }
}
