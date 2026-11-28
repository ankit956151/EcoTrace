@props([
    'title' => 'No records found',
    'message' => 'There are currently no items to display in this view.',
    'icon' => null,
    'actionText' => null,
    'actionUrl' => null,
])

<div class="py-12 px-4 text-center">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-brand-700 flex items-center justify-center border border-emerald-100 shadow-sm mb-4">
        @if($icon)
            {!! $icon !!}
        @else
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
        @endif
    </div>

    <h3 class="text-base font-bold text-slate-800">{{ $title }}</h3>
    <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">{{ $message }}</p>

    @if($actionText && $actionUrl)
        <div class="mt-5">
            <a href="{{ $actionUrl }}" class="btn-primary btn-sm">
                {{ $actionText }}
            </a>
        </div>
    @endif
</div>
