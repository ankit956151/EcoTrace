@extends('layouts.public')

@section('meta_description', 'E-waste knowledge, policy updates, safety guides and circular-economy insights from the EcoTrace operating network.')

@section('title', 'E-Waste Knowledge & Sustainability Blog — EcoTrace')

@section('content')
@php
    $hasFilters = request('search') || request('category');
@endphp

<div data-page="public-blog-index" data-search="{{ request('search') }}" data-category="{{ request('category') }}">
<section class="relative overflow-hidden bg-gradient-to-b from-[#EDF6F0] via-[#F5F9F6] to-[#F8FAF9] border-b border-emerald-100/80">
    <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
         style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute -top-24 right-0 w-96 h-96 rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="container-custom relative py-12 sm:py-16 lg:py-20">
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance max-w-3xl">
            E-Waste Knowledge &amp; Environmental News
        </h1>
        <p class="mt-3 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
            EPR mandates, data sanitization standards, battery safety protocols, and circular supply-chain engineering.
        </p>

        <form action="{{ route('blog.index') }}" method="GET" role="search" class="mt-7 flex flex-col sm:flex-row gap-2.5 max-w-2xl">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="relative flex-1">
                <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <label class="sr-only" for="blog-search">Search articles</label>
                <input id="blog-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search topics, regulations, battery safety, ITAD…" class="form-input pl-11 rounded-full">
            </div>
            <button type="submit" class="btn-primary rounded-full px-6 sm:w-auto w-full">Search</button>
            @if($hasFilters)
                <a href="{{ route('blog.index') }}" class="btn-outline rounded-full sm:w-auto w-full text-slate-600">Clear</a>
            @endif
        </form>

        <div id="blog-categories" class="flex flex-wrap items-center gap-2 mt-6"></div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-[#F8FAF9]">
    <div class="container-custom space-y-10 sm:space-y-14">
        <div id="blog-featured"></div>
        <div id="blog-results">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6" id="blog-grid"></div>
            <div id="blog-pagination" class="pt-2 flex justify-center"></div>
        </div>
    </div>
</section>

<x-cta-panel
    title="Put Sustainability Principles Into Practice"
    subtitle="Schedule a certified doorstep pickup today — and keep toxic heavy metals out of the groundwater."
    primary-label="Request E-Waste Collection Now"
/>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/public-blog-index.js') }}" defer></script>
@endpush
