@extends('layouts.admin')

@section('title', 'Blog Article Management — EcoTrace Super Admin')

@section('content')
<div class="space-y-6">
    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-slate-800 font-semibold">Blog Management</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Editorial &amp; Knowledge Base</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage articles, regulatory guides, and knowledge resources exposed on the public site and REST API.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('blog.index') }}" target="_blank" class="btn-outline text-xs px-3.5 py-2 inline-flex items-center space-x-1.5 shadow-sm">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>View Public Blog</span>
            </a>
            <a href="{{ route('admin.blog.create') }}" class="btn-primary text-xs px-4 py-2 inline-flex items-center space-x-1.5 shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Publish New Article</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.blog.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, excerpt or keywords..." class="w-full text-xs rounded-lg border border-slate-300 pl-9 pr-3 py-2 text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 placeholder-slate-400">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="category" class="w-full text-xs rounded-lg border border-slate-300 py-2 px-3 text-slate-700 focus:ring-2 focus:ring-emerald-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <select name="status" class="w-full text-xs rounded-lg border border-slate-300 py-2 px-3 text-slate-700 focus:ring-2 focus:ring-emerald-500">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn-primary text-xs py-2 px-3.5">Filter</button>
                @if(request()->anyFilled(['search', 'category', 'status']))
                    <a href="{{ route('admin.blog.index') }}" class="btn-outline text-xs py-2 px-2.5 text-slate-500 hover:text-slate-700" title="Clear Filters">&times;</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Article Table Card -->
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/90 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Article</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Author</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Published Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($articles as $article)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3 max-w-md">
                                    <img src="{{ str_starts_with($article->image_path, 'http') ? $article->image_path : asset($article->image_path) }}" alt="" class="w-12 h-10 object-cover rounded-lg border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 truncate hover:text-emerald-700">
                                            <a href="{{ route('admin.blog.edit', $article) }}">{{ $article->title }}</a>
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono truncate">/blog/{{ $article->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    {{ $article->category }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ $article->author_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $article->author_role }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($article->is_published)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                        Draft
                                    </span>
                                @endif
                                @if($article->is_featured)
                                    <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Featured
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-600 tabular-nums">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : '—' }}
                                <div class="text-[10px] text-slate-400">{{ $article->reading_time_minutes }} min read</div>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center space-x-1.5">
                                    <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-emerald-700 hover:bg-slate-100 rounded-lg" title="View Public Post">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('admin.blog.edit', $article) }}" class="p-1.5 text-slate-400 hover:text-brand-700 hover:bg-slate-100 rounded-lg" title="Edit Article">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.blog.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this article?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-slate-100 rounded-lg" title="Delete Article">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                <p class="font-semibold text-slate-700">No blog articles found</p>
                                <p class="text-xs text-slate-400 mt-1">Try resetting your search filters or publish a new article.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="p-4 border-t border-slate-200/90 bg-slate-50/50">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
