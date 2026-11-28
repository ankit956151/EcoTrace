@extends('layouts.admin')

@section('title', 'Upload Gallery Image — EcoTrace Admin')
@section('page_title', 'Gallery Manager')

@section('content')
<div class="space-y-5 max-w-3xl">
    <x-page-header
        title="Upload Gallery Image"
        subtitle="Photographs publish to the public Gallery. JPG, PNG or WebP, up to 10 MB."
    >
        <x-slot name="actions">
            <a href="{{ route('admin.gallery.index') }}" class="btn-outline">Back to Gallery</a>
        </x-slot>
    </x-page-header>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8" aria-labelledby="upload-heading">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">New Photograph</p>
        <h2 id="upload-heading" class="mt-1 text-base font-bold text-slate-900 tracking-tight">Photograph Details</h2>

        @if ($errors->any())
            <div class="mt-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800" role="alert">
                <p class="font-bold mb-1">Fix the following:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf

            <div class="space-y-1">
                <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Photograph <span class="text-rose-500">*</span></label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required
                       class="block w-full text-sm text-slate-700 file:mr-4 file:px-4 file:py-2.5 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-brand-800 file:font-semibold file:cursor-pointer hover:file:bg-emerald-100 border border-slate-300 rounded-lg bg-white p-1.5">
                <p class="text-[11px] text-slate-500">Landscape or portrait both work — the masonry grid adapts. Max 10 MB, no SVG.</p>
            </div>

            <x-input
                label="Title"
                name="title"
                :value="old('title')"
                placeholder="e.g. Recovery facility intake & weighbridge"
                required
            />

            <x-input
                label="Alt Text (accessibility)"
                name="alt_text"
                :value="old('alt_text')"
                placeholder="Describe what a screen reader should announce"
            />

            <x-textarea
                label="Description"
                name="description"
                rows="3"
                placeholder="One or two lines about what this photograph shows — shown on hover and in the lightbox."
            >{{ old('description') }}</x-textarea>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-select label="Category" name="category" required>
                    @foreach(['Collection Routes','Processing Facility','Commercial ITAD','Hazardous Handling','Refurbishment','Material Streams','Community','Operations'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </x-select>

                <x-input
                    label="Sort Order"
                    name="sort_order"
                    type="number"
                    :value="old('sort_order', 0)"
                />
            </div>

            <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50/60 cursor-pointer hover:border-emerald-300 transition-colors">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 rounded border-slate-300 text-brand-700 focus:ring-brand-700">
                <span class="text-xs font-semibold text-slate-700">Published &mdash; visible on the public Gallery page</span>
            </label>

            <div class="pt-1 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.gallery.index') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Upload &amp; Publish
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
