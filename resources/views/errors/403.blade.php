@extends('layouts.base')

@section('title', '403 — Access Forbidden')
@section('robots', 'noindex,nofollow')

@section('body')
<main id="main-content">
<div class="min-h-screen flex items-center justify-center p-6 bg-[#F8FAF9]">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 shadow-xl text-center space-y-5">
        <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto border border-rose-100 shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-rose-600 block mb-1">Access Denied (403)</span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Restricted Workspace</h1>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                You do not have the required role privileges to access this administrative or partner route. Server-side role boundaries prevent unauthorized viewing.
            </p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2">
            @auth
                @php
                    $dashRoute = match(auth()->user()->role) {
                        'admin' => route('admin.dashboard'),
                        'seller' => route('seller.dashboard'),
                        default => route('customer.dashboard'),
                    };
                @endphp
                <a href="{{ $dashRoute }}" class="btn-primary btn-sm w-full sm:w-auto">
                    Return to My Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-primary btn-sm w-full sm:w-auto">
                    Sign In to Authorized Account
                </a>
            @endauth
            <a href="{{ route('home') }}" class="btn-outline btn-sm w-full sm:w-auto">
                EcoTrace Home
            </a>
        </div>
    </div>
</div>
</main>
@endsection
