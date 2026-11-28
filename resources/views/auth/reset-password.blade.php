@extends('layouts.auth')

@section('title', 'Set New Password — EcoTrace')
@section('auth_heading', 'Set New Password')
@section('auth_subheading', 'Create a strong, unique password to secure your EcoTrace account')

@section('auth_content')
<form class="space-y-4" action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <x-input
        label="Account Email Address"
        name="email"
        type="email"
        :value="request('email')"
        required
        autocomplete="email"
    />

    <x-input
        label="New Secure Password"
        name="password"
        type="password"
        placeholder="••••••••"
        required
        autocomplete="new-password"
    />

    <x-input
        label="Confirm New Password"
        name="password_confirmation"
        type="password"
        placeholder="••••••••"
        required
        autocomplete="new-password"
    />

    <div class="pt-2">
        <button type="submit" class="btn-primary w-full py-3 font-bold text-sm shadow-md flex items-center justify-center space-x-2">
            <span>Update Password &amp; Sign In</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </button>
    </div>
</form>

<div class="mt-6 text-center text-xs text-slate-600">
    Cancel and return to sign in?
    <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">
        Back to Login &rarr;
    </a>
</div>
@endsection
