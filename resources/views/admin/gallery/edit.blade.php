@extends('layouts.admin')

@section('title', 'Edit Gallery Image — EcoTrace Admin')
@section('page_title', 'Gallery Manager')

@section('content')
<div class="space-y-5 max-w-3xl">
    <x-page-header
        title="Edit Photograph"
        subtitle="Update details — or replace the image file itself."
    >
        <x-slot name="actions">
            <a href="{{ route('admin.gallery.index') }}" class="btn-outline">Back to Gallery</a>
        </x-slot>
    </x-page-header>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800" role="alert">
            <p class="font-bold mb-1">Fix the following:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
        <!-- Current image preview -->
        <aside class="md:col-span-2">
            <figure class="rounded-2xl border border-slate-200/90 bg-white shadow-sm overflow-hidden">
                <img src="{{ $image->public_url }}" alt="{{ $image->alt_text ?? $image->title }}" class="w-full h-48 sm:h-56 object-cover">
                <figcaption class="p-4">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ $image->category }}</span>
                    <p class="mt-1.5 text-[11px] text-slate-500 leading-snug">Uploading a replacement below swaps out this image everywhere on the public page.</p>
                </figcaption>
            </figure>
        </aside>

        <!-- Edit form -->
        <section class="md:col-span-3 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6" aria-labelledby="edit-heading">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Details</p>
            <h2 id="edit-heading" class="mt-1 text-base font-bold text-slate-900 tracking-tight">Photograph Details</h2>

            <form action="{{ route('admin.gallery.update', $image) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <x-input
                    label="Title"
                    name="title"
                    :value="old('title', $image->title)"
                    required
                />

                <x-input
                    label="Alt Text (accessibility)"
                    name="alt_text"
                    :value="old('alt_text', $image->alt_text)"
                    placeholder="Describe what a screen reader should announce"
                />

                <x-textarea
                    label="Description"
                    name="description"
                    rows="3"
                    placeholder="Shown on hover and in the lightbox."
                >{{ old('description', $image->description) }}</x-textarea>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-select label="Category" name="category" required>
                        @foreach(['Collection Routes','Processing Facility','Commercial ITAD','Hazardous Handling','Refurbishment','Material Streams','Community','Operations'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $image->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </x-select>

                    <x-input
                        label="Sort Order"
                        name="sort_order"
                        type="number"
                        :value="old('sort_order', $image->sort_order)"
                    />
                </div>

                <div class="space-y-1">
                    <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Replace Image (optional)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-slate-700 file:mr-4 file:px-4 file:py-2.5 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-brand-800 file:font-semibold file:cursor-pointer hover:file:bg-emerald-100 border border-slate-300 rounded-lg bg-white p-1.5">
                </div>

                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50/60 cursor-pointer hover:border-emerald-300 transition-colors">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $image->is_active)) class="w-5 h-5 rounded border-slate-300 text-brand-700 focus:ring-brand-700">
                    <span class="text-xs font-semibold text-slate-700">Published &mdash; visible on the public Gallery page</span>
                </label>

                <div class="pt-1 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin.gallery.index') }}" class="btn-ghost">Cancel</a>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
