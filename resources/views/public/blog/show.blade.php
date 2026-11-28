@extends('layouts.public')

@section('og_type', 'article')
@section('meta_description', 'E-waste insights from EcoTrace: policy, safety, data destruction and certified recycling for homes and enterprises.')

@section('title', 'Article — EcoTrace Insights')

@section('content')
<div data-page="public-blog-show" data-slug="{{ request()->route('slug') }}">
<section class="relative overflow-hidden bg-gradient-to-b from-[#EDF6F0] to-[#F8FAF9] border-b border-emerald-100/80">
    <div class="container-custom max-w-5xl pt-8 sm:pt-12 pb-8 sm:pb-10">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-brand-800 transition-colors">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-brand-800 transition-colors">Blog</a>
            <span aria-hidden="true">/</span>
            <span id="article-category-crumb" class="text-slate-800 font-semibold truncate max-w-[14rem] sm:max-w-xs">Article</span>
        </nav>

        <div class="mt-6 grid lg:grid-cols-12 gap-6 lg:gap-10 lg:items-end">
            <div class="lg:col-span-9 space-y-4">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs">
                    <span id="article-category" class="badge badge-success text-[10px]">—</span>
                    <span id="article-date" class="text-slate-500">—</span>
                    <span class="text-slate-400" aria-hidden="true">·</span>
                    <span id="article-reading" class="text-slate-500">— min read</span>
                </div>

                <h1 id="article-title" class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 font-heading tracking-tight leading-[1.12] text-balance">
                    Loading article…
                </h1>
                <p id="article-excerpt" class="text-base sm:text-lg text-slate-600 leading-relaxed"></p>
            </div>
        </div>

        <div class="mt-6 pt-6 border-t border-emerald-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span id="article-author-initial" class="w-11 h-11 rounded-full bg-brand-800 text-white font-bold flex items-center justify-center text-sm flex-shrink-0" aria-hidden="true">—</span>
                <span>
                    <span id="article-author" class="block text-sm font-bold text-slate-900">—</span>
                    <span id="article-author-role" class="block text-xs text-slate-500"></span>
                </span>
            </div>

            <a href="{{ route('blog.index') }}" class="btn-outline btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Back to All Articles</span>
            </a>
        </div>
    </div>
</section>

<article class="py-10 sm:py-14 bg-[#F8FAF9]">
    <div class="container-custom max-w-5xl grid lg:grid-cols-12 gap-8 lg:gap-12">
        <div class="lg:col-span-8 space-y-8">
            <img id="article-image" src="" alt="" width="1280" height="640" class="hidden w-full h-56 sm:h-80 lg:h-96 object-cover rounded-2xl border border-slate-200 shadow-md">

            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-10 shadow-sm overflow-hidden">
                <div id="article-body" class="article-body">
                    <p class="text-sm text-slate-500">Loading article…</p>
                </div>

                <div class="mt-8 p-5 sm:p-6 rounded-xl bg-emerald-50 border border-emerald-200 space-y-2">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-800">Why this matters</p>
                    <p class="text-xs sm:text-sm text-emerald-950 leading-relaxed">
                        A digitised, GPS-stamped chain of custody for retired IT hardware is no longer just ESG best practice — for regulated entities it is an enforceable obligation under national environmental law.
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500">
                        <span class="font-bold text-slate-700">Share this article</span>
                        <a id="share-twitter" href="#" target="_blank" rel="noopener noreferrer" class="hover:text-brand-800 transition-colors font-semibold">Twitter / X</a>
                        <a id="share-linkedin" href="#" target="_blank" rel="noopener noreferrer" class="hover:text-brand-800 transition-colors font-semibold">LinkedIn</a>
                    </div>
                    <a href="{{ route('register') }}" class="btn-primary btn-sm">
                        Schedule Collection Request
                    </a>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24 lg:self-start">
            <div id="related-wrap" class="hidden bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500">Related reading</h2>
                <ul id="related-list" class="mt-4 divide-y divide-slate-100"></ul>
            </div>

            <div class="bg-[#06130D] rounded-2xl p-6 text-emerald-100 space-y-3 border border-emerald-900/60">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-lime-400">Dispose of devices, not data</p>
                <p class="text-xs text-slate-300 leading-relaxed">Every EcoTrace pickup ends with a serialized recycling certificate — printed or digital, audit-ready for EPR filings.</p>
                <a href="{{ route('register') }}" class="btn-accent btn-sm rounded-full w-full text-slate-950 font-bold">Get a Certificate</a>
            </div>
        </aside>
    </div>
</article>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/public-blog-show.js') }}" defer></script>
@endpush
