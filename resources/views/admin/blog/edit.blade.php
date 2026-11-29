@extends('layouts.admin')

@section('title', 'Edit Blog Article — EcoTrace Super Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('admin.blog.index') }}" class="hover:text-emerald-700">Blog Articles</a>
                <span>&rsaquo;</span>
                <span class="text-slate-800 font-semibold">Edit Article</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Edit Blog Article</h1>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="btn-outline text-xs px-3.5 py-2 inline-flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Preview Live</span>
            </a>
            <a href="{{ route('admin.blog.index') }}" class="btn-outline text-xs px-3.5 py-2">
                &larr; Back
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <form action="{{ route('admin.blog.update', $article) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Article Title <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required class="w-full text-sm rounded-xl border border-slate-300 p-3 text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Category <span class="text-rose-500">*</span>
                </label>
                <select id="category" name="category" required class="w-full text-xs rounded-xl border border-slate-300 p-3 text-slate-700 focus:ring-2 focus:ring-emerald-500">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $article->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    URL Slug <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $article->slug) }}" required class="w-full text-xs rounded-xl border border-slate-300 p-3 text-slate-800 focus:ring-2 focus:ring-emerald-500 font-mono">
                @error('slug') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="author_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Author Name <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="author_name" name="author_name" value="{{ old('author_name', $article->author_name) }}" required class="w-full text-xs rounded-xl border border-slate-300 p-3 text-slate-800 focus:ring-2 focus:ring-emerald-500">
                @error('author_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="author_role" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Author Role / Designation
                </label>
                <input type="text" id="author_role" name="author_role" value="{{ old('author_role', $article->author_role) }}" class="w-full text-xs rounded-xl border border-slate-300 p-3 text-slate-800 focus:ring-2 focus:ring-emerald-500">
                @error('author_role') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Short Excerpt / Summary <span class="text-rose-500">*</span>
                </label>
                <textarea id="excerpt" name="excerpt" rows="2" required class="w-full text-xs rounded-xl border border-slate-300 p-3 text-slate-800 focus:ring-2 focus:ring-emerald-500">{{ old('excerpt', $article->excerpt) }}</textarea>
                @error('excerpt') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Current Cover & Presets -->
            <div class="sm:col-span-2">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Cover Photo
                    </label>
                    <span class="text-xs text-slate-500">Current: <span class="font-mono text-slate-600">{{ $article->image_path }}</span></span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-3">
                    @php
                        $presets = [
                            'images/ewaste/ewaste-recycling.jpg' => 'Industrial Recycling',
                            'images/ewaste/components.jpg' => 'Motherboards & PCBs',
                            'images/ewaste/batteries.jpg' => 'Battery Tech',
                            'images/ewaste/servers.jpg' => 'Enterprise Servers',
                            'images/ewaste/laptops.jpg' => 'Laptops & ITAD',
                            'images/ewaste/recycling-center.jpg' => 'Sorting Facility',
                            'images/ewaste/sustainable-tech.jpg' => 'Circular Tech',
                            'images/ewaste/smartphones.jpg' => 'Consumer Devices',
                        ];
                    @endphp
                    @foreach($presets as $path => $label)
                        <label class="relative flex flex-col items-center cursor-pointer border rounded-xl p-2 hover:border-emerald-500 transition-colors {{ old('image_preset', $article->image_path) === $path ? 'border-emerald-600 bg-emerald-50/50 ring-2 ring-emerald-500/30' : 'border-slate-200 bg-white' }}">
                            <input type="radio" name="image_preset" value="{{ $path }}" class="sr-only" {{ old('image_preset', $article->image_path) === $path ? 'checked' : '' }}>
                            <img src="{{ asset($path) }}" alt="{{ $label }}" class="w-full h-16 object-cover rounded-lg mb-1.5">
                            <span class="text-[10px] font-semibold text-slate-700 text-center truncate w-full">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="pt-2">
                    <span class="text-xs text-slate-500 block mb-1">Or upload new replacement photo file:</span>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-700 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold hover:file:bg-slate-200 border border-slate-300 rounded-xl p-1.5">
                </div>
            </div>

            <!-- Full Content -->
            <div class="sm:col-span-2">
                <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Article Content (HTML allowed) <span class="text-rose-500">*</span>
                </label>
                <textarea id="content" name="content" rows="14" required class="w-full text-xs font-mono rounded-xl border border-slate-300 p-3.5 text-slate-800 focus:ring-2 focus:ring-emerald-500">{{ old('content', $article->content) }}</textarea>
                @error('content') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Publish & Feature Flags -->
            <div class="sm:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div class="flex items-center space-x-6">
                    <label class="flex items-center space-x-2.5 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500" {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
                        <span class="text-xs font-bold text-slate-800">Published on Public Website &amp; API</span>
                    </label>
                    <label class="flex items-center space-x-2.5 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                        <span class="text-xs font-bold text-slate-800">Featured Hero Story</span>
                    </label>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="reading_time_minutes" class="text-xs text-slate-600">Reading time (mins):</label>
                    <input type="number" id="reading_time_minutes" name="reading_time_minutes" value="{{ old('reading_time_minutes', $article->reading_time_minutes) }}" min="1" max="60" class="w-16 text-xs text-center rounded-lg border border-slate-300 py-1.5 text-slate-800">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
            <span class="text-[11px] text-slate-500">UUID: <code class="font-mono text-slate-600">{{ $article->uuid }}</code></span>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.blog.index') }}" class="btn-outline text-xs px-4 py-2.5">Cancel</a>
                <button type="submit" class="btn-primary text-xs font-bold px-6 py-2.5 shadow-md">
                    Update Article
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
