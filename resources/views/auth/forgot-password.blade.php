@extends('layouts.auth')

@section('title', 'Forgot Password — EcoTrace')
@section('auth_heading', 'Reset Your Password')
@section('auth_subheading', 'Enter your registered email and we will send secure password reset instructions')

@section('auth_content')
<form class="space-y-4" action="{{ route('password.email') }}" method="POST">
    @csrf

    <x-input
        label="Registered Email Address"
        name="email"
        type="email"
        placeholder="you@ecotrace.test"
        required
        autocomplete="email"
    />

    <div class="pt-2">
        <button type="submit" class="btn-primary w-full py-3 font-bold text-sm shadow-md flex items-center justify-center space-x-2">
            <span>Send Reset Instructions</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </button>
    </div>
</form>

<div class="mt-6 text-center text-xs text-slate-600">
    Remembered your password?
    <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">
        Back to Sign In &rarr;
    </a>
</div>
@endsection
