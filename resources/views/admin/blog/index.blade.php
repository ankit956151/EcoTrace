@extends('layouts.admin')

@section('title', 'Blog Article Management — EcoTrace Super Admin')
@section('page_title', 'Editorial & Knowledge Base')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Editorial & Knowledge Base"
        subtitle="Manage articles, regulatory guides, and knowledge resources exposed on the public site."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Blog Articles' => null
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer" class="btn-outline btn-sm rounded-full px-4">View Public Blog</a>
            <a href="{{ route('admin.blog.create') }}" class="btn-primary btn-sm rounded-full px-4">Publish New Article</a>
        </x-slot:actions>
    </x-page-header>

    {{-- Filter & Search Toolbar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.blog.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, excerpt or keywords..." class="form-input pl-9">
                <svg class="w-4 h-4 text-slate-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <select name="status" class="form-select flex-1">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn-primary rounded-full px-4 shrink-0">Filter</button>
                @if(request()->anyFilled(['search', 'category', 'status']))
                    <a href="{{ route('admin.blog.index') }}" class="w-10 h-10 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center shrink-0" title="Clear Filters" aria-label="Clear Filters">&times;</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Article List Card (Zero horizontal scroll) --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile / Tablet Stacked Cards (< md) --}}
        <ul class="md:hidden divide-y divide-slate-100">
            @forelse($articles as $article)
                <li class="p-4 space-y-3">
                    <div class="flex items-start gap-3">
                        <img src="{{ str_starts_with($article->image_path, 'http') ? $article->image_path : asset($article->image_path) }}" alt="" class="w-14 h-12 object-cover rounded-xl border border-slate-200 shrink-0">
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.blog.edit', $article) }}" class="text-sm font-bold text-slate-900 hover:text-brand-700 line-clamp-2">{{ $article->title }}</a>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $article->category }} &middot; {{ $article->published_at ? $article->published_at->format('d M Y') : 'Draft' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $article->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $article->is_published ? 'Published' : 'Draft' }}
                        </span>
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="w-10 h-10 rounded-full border border-slate-200 text-slate-600 hover:text-brand-700 flex items-center justify-center" title="View Public Post" aria-label="View Public Post">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            <a href="{{ route('admin.blog.edit', $article) }}" class="w-10 h-10 rounded-full border border-slate-200 text-slate-600 hover:text-brand-700 flex items-center justify-center" title="Edit Article" aria-label="Edit Article">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.blog.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this article?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-10 rounded-full border border-rose-200 text-rose-600 hover:bg-rose-50 flex items-center justify-center cursor-pointer" title="Delete Article" aria-label="Delete Article">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            @empty
                <li class="py-12 px-4 text-center text-xs text-slate-500">No blog articles found.</li>
            @endforelse
        </ul>

        {{-- Desktop Full-Fit Table --}}
        <table class="hidden md:table w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                    <th class="py-3 px-4">Article</th>
                    <th class="py-3 px-4">Category &amp; Author</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4">Published</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($articles as $article)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-4 max-w-xs">
                            <div class="flex items-center gap-3">
                                <img src="{{ str_starts_with($article->image_path, 'http') ? $article->image_path : asset($article->image_path) }}" alt="" class="w-12 h-10 object-cover rounded-lg border border-slate-200 shrink-0">
                                <div class="min-w-0">
                                    <a href="{{ route('admin.blog.edit', $article) }}" class="font-bold text-slate-900 hover:text-brand-700 block truncate">{{ $article->title }}</a>
                                    <div class="text-[11px] text-slate-500 font-mono truncate">/blog/{{ $article->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                {{ $article->category }}
                            </span>
                            <div class="text-[11px] text-slate-500 mt-1">{{ $article->author_name }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($article->is_published)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Published</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">Draft</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                            <div>{{ $article->published_at ? $article->published_at->format('d M Y') : '—' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $article->reading_time_minutes }} min read</div>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="w-9 h-9 rounded-full border border-slate-200 text-slate-500 hover:text-brand-700 hover:border-brand-600 flex items-center justify-center transition-colors" title="View Public Post" aria-label="View Public Post">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <a href="{{ route('admin.blog.edit', $article) }}" class="w-9 h-9 rounded-full border border-slate-200 text-slate-500 hover:text-brand-700 hover:border-brand-600 flex items-center justify-center transition-colors" title="Edit Article" aria-label="Edit Article">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.blog.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this article?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-9 h-9 rounded-full border border-slate-200 text-slate-500 hover:text-rose-600 hover:border-rose-300 hover:bg-rose-50 flex items-center justify-center transition-colors cursor-pointer" title="Delete Article" aria-label="Delete Article">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-500">
                            <p class="font-semibold text-slate-700">No blog articles found</p>
                            <p class="text-xs text-slate-500 mt-1">Try resetting your search filters or publish a new article.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($articles->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
