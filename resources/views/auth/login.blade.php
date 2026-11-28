@extends('layouts.base')

@section('title', 'Sign In — EcoTrace')
@section('meta_description', 'Sign in to your EcoTrace customer, collection partner, or administrator portal.')

@section('body')
<div class="min-h-[100dvh] lg:h-[100dvh] lg:overflow-hidden flex flex-col lg:flex-row bg-white">

    <!-- =====================================================================
         LEFT PANEL (Desktop PC View: Matching Split-Screen Design)
         ===================================================================== -->
    <aside class="hidden lg:flex lg:w-[40%] xl:w-[38%] bg-[#06130D] text-white flex-col justify-between p-8 xl:p-12 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
             style="background-image: radial-gradient(circle at 15% 15%, rgba(16, 185, 129, 0.22), transparent 45%), radial-gradient(circle at 85% 85%, rgba(163, 230, 53, 0.12), transparent 45%);"></div>

        <!-- Top: High-Contrast Logo & Back Link -->
        <div class="relative z-10 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center bg-white/95 px-3.5 py-2 rounded-xl shadow-sm focus-visible:outline-emerald-400" aria-label="EcoTrace Home">
                <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" width="150" height="34" class="h-7 w-auto object-contain">
            </a>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-emerald-300 hover:text-white transition inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Back to Home</span>
            </a>
        </div>

        <!-- Middle: Portal Access Details -->
        <div class="relative z-10 space-y-6 my-auto">
            <div class="space-y-2.5">
                <h1 class="text-2xl xl:text-3xl font-extrabold tracking-tight text-white font-heading leading-[1.15]">
                    Sign In to EcoTrace
                </h1>
                <p class="text-xs xl:text-sm text-slate-300 leading-relaxed max-w-md">
                    Access your role-based workspace to schedule pickups, manage field dispatches, or audit chain-of-custody records.
                </p>
            </div>

            <div class="space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-lime-400">Unified Portal Access</p>
                <ul class="space-y-3 text-sm text-slate-200">
                    @foreach([
                        ['Customer Portal', 'Book doorstep pickups, track live milestones, and download certificates.'],
                        ['Collection Partner Portal', 'View assigned orders, log weighments, and update field schedules.'],
                        ['Admin Control Center', 'Verify partners, assign dispatches, and export compliance reports.'],
                    ] as [$title, $desc])
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-md bg-emerald-900/90 border border-emerald-700/70 text-lime-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </span>
                            <div>
                                <p class="font-bold text-white text-xs xl:text-sm">{{ $title }}</p>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Bottom: Compliance & Security -->
        <div class="relative z-10 pt-5 border-t border-emerald-900/70 space-y-2.5">
            <div class="flex flex-wrap gap-2">
                @foreach(['CPCB Authorized', 'ISO 14001', 'NIST SP 800-88'] as $badge)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/90 border border-emerald-800/60 text-[10px] font-semibold uppercase tracking-wider text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-lime-400" aria-hidden="true"></span>
                        {{ $badge }}
                    </span>
                @endforeach
            </div>
            <p class="text-[11px] text-slate-400">
                Session fixation protection, CSRF verification, and rate-limited login security enabled.
            </p>
        </div>
    </aside>

    <!-- =====================================================================
         RIGHT PANEL (No Outer Card — Clean Grid Form, Zero Page Scroll on PC)
         ===================================================================== -->
    <main id="main-content" class="flex-1 flex flex-col justify-center bg-white py-8 px-5 sm:px-10 lg:px-14 xl:px-20">
        <div class="w-full max-w-lg mx-auto">

            <!-- Mobile / Tablet Header -->
            <div class="lg:hidden mb-6 flex items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg" aria-label="EcoTrace Home">
                    <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" width="150" height="36" class="h-8 w-auto object-contain">
                </a>
                <a href="{{ route('register') }}" class="text-xs font-bold text-emerald-700 hover:underline">Create Account &rarr;</a>
            </div>

            <!-- Heading -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-6 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading tracking-tight">
                        Welcome back
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Enter your credentials to access your EcoTrace workspace.
                    </p>
                </div>
                <p class="hidden lg:block text-xs text-slate-600 shrink-0">
                    New here?
                    <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:underline">Register &rarr;</a>
                </p>
            </div>

            @if(session('status'))
                <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form id="login-form" class="space-y-4" action="{{ route('login') }}" method="POST" novalidate>
                @csrf

                <div data-field>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email Address <span class="text-rose-600">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@ecotrace.test" class="form-input @error('email') border-rose-400 @enderror">
                    <p class="field-error hidden mt-1 text-xs text-rose-600 font-medium" aria-live="polite"></p>
                </div>

                <div data-field>
                    <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Password <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="form-input pr-11 @error('password') border-rose-400 @enderror">
                        <button type="button" id="toggle-login-password" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700" aria-label="Show password">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                    <p class="field-error hidden mt-1 text-xs text-rose-600 font-medium" aria-live="polite"></p>
                </div>

                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-emerald-700 border-slate-300 focus:ring-emerald-600">
                        <span class="font-medium">Remember this device</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="font-bold text-emerald-700 hover:text-emerald-800 hover:underline transition">
                        Forgot Password?
                    </a>
                </div>

                <div class="pt-1">
                    <button type="submit" class="btn-primary btn-lg rounded-full w-full font-bold shadow-md shadow-emerald-900/15">
                        <span>Sign In to Workspace</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>

            <!-- Quick Role Demo Selector -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        One-Click Demo Credentials
                    </span>
                    <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                        Development Mode
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2.5">
                    <button type="button" onclick="fillCredentials('customer@ecotrace.test', 'password')" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-emerald-50 hover:border-emerald-300 text-left transition group">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-emerald-800 flex items-center justify-between">
                            <span>Customer</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        </div>
                        <div class="text-[10px] text-slate-500 truncate mt-0.5">TechNova IT</div>
                    </button>
                    <button type="button" onclick="fillCredentials('partner@ecotrace.test', 'password')" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-emerald-50 hover:border-emerald-300 text-left transition group">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-emerald-800 flex items-center justify-between">
                            <span>Partner</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        </div>
                        <div class="text-[10px] text-slate-500 truncate mt-0.5">GreenLogix</div>
                    </button>
                    <button type="button" onclick="fillCredentials('admin@ecotrace.test', 'password')" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-emerald-50 hover:border-emerald-300 text-left transition group">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-emerald-800 flex items-center justify-between">
                            <span>Admin</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                        </div>
                        <div class="text-[10px] text-slate-500 truncate mt-0.5">Super Admin</div>
                    </button>
                </div>
            </div>

            <div class="mt-5 text-center text-xs text-slate-600 lg:hidden">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:underline">
                    Register as Generator or Partner &rarr;
                </a>
            </div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
function fillCredentials(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    if (window.EcoTrace && window.EcoTrace.toast) {
        EcoTrace.toast('Filled credentials for ' + email, 'info');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.getElementById('toggle-login-password');
    var pwInput = document.getElementById('password');
    if (toggleBtn && pwInput) {
        toggleBtn.addEventListener('click', function () {
            var isPassword = pwInput.type === 'password';
            pwInput.type = isPassword ? 'text' : 'password';
            toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    }

    var form = document.getElementById('login-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            var email = document.getElementById('email');
            var pass = document.getElementById('password');
            var invalid = null;

            [email, pass].forEach(function (input) {
                var wrap = input.closest('[data-field]');
                var err = wrap ? wrap.querySelector('.field-error') : null;
                var val = (input.value || '').trim();
                var msg = '';
                if (!val) msg = 'This field is required.';
                else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) msg = 'Enter a valid email address.';

                if (msg) {
                    input.classList.add('border-rose-400');
                    if (err) { err.textContent = msg; err.classList.remove('hidden'); }
                    if (!invalid) invalid = input;
                } else {
                    input.classList.remove('border-rose-400');
                    if (err) { err.textContent = ''; err.classList.add('hidden'); }
                }
            });

            if (invalid) {
                e.preventDefault();
                invalid.focus();
            }
        });
    }
});
</script>
@endpush
