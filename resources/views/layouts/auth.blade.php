@extends('layouts.base')

@section('body')
<div class="min-h-[100dvh] flex flex-col justify-center py-10 sm:py-12 relative overflow-hidden bg-slate-50">
    <!-- Subtle Background Accents -->
    <div class="absolute -top-32 -left-32 w-72 sm:w-96 h-72 sm:h-96 bg-emerald-200/40 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -bottom-32 -right-32 w-72 sm:w-96 h-72 sm:h-96 bg-brand-200/30 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

    <main id="main-content" class="relative z-10 w-full">
        <div class="sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center group rounded-lg focus-visible:outline-brand-800" aria-label="EcoTrace Home">
                <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" width="180" height="48" class="h-12 w-auto object-contain group-hover:opacity-90 transition-opacity">
            </a>

            <h1 class="mt-4 text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 text-balance">
                @yield('auth_heading', 'Sign in to your account')
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-600">
                @yield('auth_subheading', 'Access your e-waste collection and tracking portal')
            </p>
        </div>

        <div class="mt-6 sm:mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
            <div class="bg-white py-6 sm:py-8 px-5 sm:px-10 shadow-xl shadow-slate-200/60 rounded-2xl border border-slate-200/80">
                @if(session('status'))
                    <div class="alert-box mb-5 !p-3.5 !rounded-lg !text-xs bg-emerald-50 border-emerald-200 text-emerald-800" role="status">
                        <span>{{ session('status') }}</span>
                        <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert-box mb-5 !p-3.5 !rounded-lg !text-xs bg-emerald-50 border-emerald-200 text-emerald-800" role="status">
                        <span>{{ session('success') }}</span>
                        <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-box mb-5 !p-3.5 !rounded-lg !text-xs bg-rose-50 border-rose-200 text-rose-800" role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" data-dismiss="alert" class="text-rose-700 hover:text-rose-900 min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif

                @yield('auth_content')
            </div>

            <p class="mt-6 text-center text-xs sm:text-sm text-slate-600">
                <a href="{{ route('home') }}" class="font-medium text-brand-700 hover:text-brand-800 inline-flex items-center gap-1 py-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Back to EcoTrace Home</span>
                </a>
            </p>
        </div>
    </main>
</div>
@endsection
