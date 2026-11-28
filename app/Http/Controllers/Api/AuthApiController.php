<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthApiController extends BaseApiController
{
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $throttleKey = 'api-login:'.$this->throttleKey($validated['email'], $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return $this->fail(
                "Too many login attempts. Please try again in {$seconds} seconds.",
                429
            );
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return $this->fail('Invalid email or password credentials provided.', 401);
        }

        if ($user->status !== 'active') {
            RateLimiter::hit($throttleKey, 60);

            return $this->fail('Account is deactivated or pending verification.', 403);
        }

        RateLimiter::clear($throttleKey);

        $plainToken = Str::random(64);

        $user->forceFill([
            'api_token' => hash('sha256', $plainToken),
            'api_token_expires_at' => now()->addDays(30),
        ])->save();

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'api_login',
            'target_type' => 'User',
            'target_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['role' => $user->role, 'device_name' => $validated['device_name'] ?? null],
        ]);

        return $this->ok([
            'token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_at' => $user->api_token_expires_at?->toIso8601String(),
            'user' => new UserResource($user->load('partnerProfile')),
        ], 'Authentication successful.');
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $user->forceFill([
                'api_token' => null,
                'api_token_expires_at' => null,
            ])->save();
        }

        return $this->ok(null, 'Authentication token revoked successfully.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->ok(new UserResource($request->user()->load('partnerProfile')));
    }

    protected function throttleKey(string $email, ?string $ip): string
    {
        return hash('sha256', Str::lower($email).'|'.$ip);
    }
}
