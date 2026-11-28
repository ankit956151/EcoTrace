@extends('layouts.auth')

@section('title', 'Verify Email — EcoTrace')
@section('auth_heading', 'Verify Your Email Address')
@section('auth_subheading', 'We sent an email verification link to your registered email')

@section('auth_content')
<div class="space-y-4 text-xs text-slate-600 leading-relaxed text-center">
    <div class="w-12 h-12 mx-auto rounded-full bg-emerald-50 text-brand-700 flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
    </div>

    <p>
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?
    </p>

    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary btn-sm">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ghost btn-sm text-rose-600">
                Log Out
            </button>
        </form>
    </div>
</div>
@endsection
