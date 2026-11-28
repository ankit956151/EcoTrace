@extends('layouts.base')

@section('title', '404 â€” Page Not Found')

@section('robots', 'noindex,nofollow')

@section('body')
<main id="main-content">
<div class="min-h-screen flex items-center justify-center p-6 bg-[#F8FAF9]">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 shadow-xl text-center space-y-5">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto border border-amber-100 shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600 block mb-1">Resource Not Found (404)</span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Page Does Not Exist</h1>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                The collection request, manifest record, or portal page you were looking for could not be located or may have been archived.
            </p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2">
            <a href="{{ route('home') }}" class="btn-outline w-full sm:w-auto">
                &larr; EcoTrace Home
            </a>
            <a href="{{ route('home') }}" class="btn-primary w-full sm:w-auto">
                EcoTrace Home
            </a>
        </div>
    </div>
</div>
</main>
@endsection
