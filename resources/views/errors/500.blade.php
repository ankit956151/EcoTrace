@extends('layouts.base')

@section('title', '500 â€” Internal Server Error')

@section('robots', 'noindex,nofollow')

@section('body')
<main id="main-content">
<div class="min-h-screen flex items-center justify-center p-6 bg-[#F8FAF9]">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 shadow-xl text-center space-y-5">
        <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto border border-rose-100 shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-rose-600 block mb-1">Server Exception (500)</span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">System Encountered an Error</h1>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                An unexpected condition occurred while executing your request. The incident has been recorded in the central operational log for engineering investigation.
            </p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2">
            <a href="{{ route('home') }}" class="btn-primary w-full sm:w-auto">
                Return to Home
            </a>
            <a href="{{ route('contact') }}" class="btn-outline w-full sm:w-auto">
                Report Incident
            </a>
        </div>
    </div>
</div>
</main>
@endsection
