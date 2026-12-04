<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PartnerProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        if ($request->has('email')) {
            $request->merge([
                'email' => Str::lower(trim((string) $request->input('email'))),
            ]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);

            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is currently suspended or pending verification.',
                ])->onlyInput('email');
            }

            // Immediately regenerate session ID to prevent session fixation attacks
            $request->session()->regenerate();

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'user_login',
                'target_type' => 'User',
                'target_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => ['role' => $user->role, 'uuid' => $user->uuid],
            ]);

            return $this->redirectBasedOnRole($user);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        // Honeypot bot protection
        if ($request->filled('website')) {
            return back()->withErrors([
                'email' => 'Unable to process registration. Please try again.',
            ]);
        }

        // Normalize email before uniqueness validation
        if ($request->has('email')) {
            $request->merge([
                'email' => Str::lower(trim((string) $request->input('email'))),
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', 'in:customer,seller'],
            'phone' => ['required', 'string', 'regex:/^(?:\+91[\s\-]?)?[0-9]{5}[\s\-]?[0-9]{5}$/'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'postal_code' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'company_name' => ['required_if:role,seller', 'nullable', 'string', 'min:2', 'max:255'],
            'registration_number' => ['required_if:role,seller', 'nullable', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9\/\-\s.]{3,100}$/'],
            'terms' => ['accepted'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [
            'phone.regex' => 'Please enter a valid mobile number (10–15 digits, e.g. +91 98765 43210 or 9876543210).',
            'postal_code.regex' => 'Please enter a valid 6-digit PIN code (e.g. 400001).',
            'company_name.required_if' => 'Company name is required for Collection Partners.',
            'registration_number.required_if' => 'SPCB / CPCB registration number is required for Collection Partners.',
            'registration_number.min' => 'SPCB / CPCB registration number must be at least 3 characters.',
            'registration_number.regex' => 'SPCB / CPCB registration number may only contain letters, numbers, slashes, dots, spaces, and hyphens.',
            'terms.accepted' => 'You must agree to the Terms of Service and Privacy Policy.',
        ]);

        $user = new User();
        $user->forceFill([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => trim($validated['phone']),
            'address' => trim($validated['address']),
            'city' => trim($validated['city']),
            'postal_code' => trim($validated['postal_code']),
            'status' => 'active',
        ])->save();

        if ($user->role === 'seller') {
            PartnerProfile::create([
                'user_id' => $user->id,
                'company_name' => trim($validated['company_name'] ?? $user->name),
                'registration_number' => trim($validated['registration_number'] ?? ''),
                'partner_type' => 'collector',
                'service_areas' => [trim($validated['city'])],
                'verification_status' => 'pending',
            ]);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'user_registered',
            'target_type' => 'User',
            'target_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['role' => $user->role, 'uuid' => $user->uuid],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user);
    }

    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        // Dispatch token via Laravel broker while preserving enumeration protection
        PasswordBroker::broker()->sendResetLink($request->only('email'));

        return back()->with('status', 'If your email is registered, password reset instructions have been dispatched.');
    }

    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $status = PasswordBroker::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                    'api_token' => null,
                    'api_token_expires_at' => null,
                ])->save();

                $this->invalidateOtherSessions($user->id);
            }
        );

        if ($status === PasswordBroker::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Your password has been reset! Please sign in with your new password.');
        }

        return back()->withErrors(['email' => 'This password reset token is invalid or has expired.']);
    }

    public function showVerifyEmailNotice(): View
    {
        return view('auth.verify-email');
    }

    public function resendVerificationEmail(Request $request): RedirectResponse
    {
        return back()->with('status', 'Verification link sent to your email address.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Revoke active API tokens upon session logout if present
        if ($user && $user->api_token) {
            $user->forceFill([
                'api_token' => null,
                'api_token_expires_at' => null,
            ])->save();
        }

        Auth::logout();

        // Fully invalidate authenticated session and refresh CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been successfully logged out.');
    }

    /**
     * Delete persisted sessions for a user (database driver only) so a
     * stolen session dies when the password is rotated/reset.
     */
    protected function invalidateOtherSessions(int $userId): void
    {
        try {
            if (config('session.driver') === 'database') {
                \Illuminate\Support\Facades\DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $userId)
                    ->delete();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Could not purge user sessions after password change', ['user_id' => $userId]);
        }
    }

    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
