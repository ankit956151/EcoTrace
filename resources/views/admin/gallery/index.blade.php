@extends('layouts.admin')

@section('title', 'Gallery Manager — EcoTrace Admin')
@section('page_title', 'Operations Gallery')

@section('content')
<div class="space-y-5">
    <x-page-header
        title="Gallery Manager"
        subtitle="Upload, order, publish or remove photographs shown on the public Gallery page."
    >
        <x-slot name="actions">
            <a href="{{ route('admin.gallery.create') }}" class="btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Upload Image
            </a>
        </x-slot>
    </x-page-header>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm" aria-labelledby="gallery-admin-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Library</p>
                <h2 id="gallery-admin-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Gallery Images</h2>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700 tabular-nums shrink-0">{{ $images->total() }} total</span>
        </div>

        @if($images->count() > 0)
            <div data-ajax-region id="region-admin-gallery">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5 p-4 sm:p-5">
                @foreach($images as $image)
                    <article class="rounded-xl border border-slate-200/90 overflow-hidden bg-slate-50 flex flex-col">
                        <div class="relative h-40 overflow-hidden bg-slate-200">
                            <img src="{{ $image->public_url }}" alt="{{ $image->alt_text ?? $image->title }}" loading="lazy" class="w-full h-full object-cover">
                            <span class="absolute top-2 left-2 inline-flex items-center px-2 py-0.5 rounded-md bg-slate-950/70 backdrop-blur-sm text-[9px] font-bold uppercase tracking-wider text-lime-300">{{ $image->category }}</span>
                            @if(! $image->is_active)
                                <span class="absolute top-2 right-2 inline-flex items-center px-2 py-0.5 rounded-md bg-rose-600 text-[9px] font-bold uppercase tracking-wider text-white">Hidden</span>
                            @elseif($image->is_sample)
                                <span class="absolute top-2 right-2 inline-flex items-center px-2 py-0.5 rounded-md bg-amber-400 text-[9px] font-bold uppercase tracking-wider text-amber-950">Sample</span>
                            @endif
                        </div>
                        <div class="p-4 flex flex-col gap-2 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 leading-snug line-clamp-2 min-h-[2.5rem]">{{ $image->title }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-2 leading-snug">{{ $image->description ?: 'No description provided.' }}</p>
                            <div class="mt-auto flex items-center justify-between gap-2 pt-2 border-t border-slate-200">
                                <span class="text-[10px] font-semibold text-slate-500 tabular-nums">Sort #{{ $image->sort_order }}</span>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.gallery.edit', $image) }}" class="btn-secondary btn-sm text-[11px]" aria-label="Edit {{ $image->title }}">Edit</a>
                                    <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST" onsubmit="return confirm('Remove this image from the gallery? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm text-[11px]" aria-label="Delete {{ $image->title }}">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="px-4 sm:px-6 py-4 border-t border-slate-100">
                {{ $images->links() }}
            </div>
            </div>
        @else
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 mx-auto flex items-center justify-center mb-3" aria-hidden="true">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Gallery is empty</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Upload your first photograph to showcase the network on the public Gallery page.</p>
                <a href="{{ route('admin.gallery.create') }}" class="btn-primary mt-5">Upload Image</a>
            </div>
        @endif
    </section>
</div>
@endsection
