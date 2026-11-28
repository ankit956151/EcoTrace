@props([
    'title',
    'subtitle' => null,
    'primaryLabel' => 'Request E-Waste Collection',
    'primaryUrl' => null,
    'secondaryLabel' => null,
    'secondaryUrl' => null,
])

@php
    $auth_user = auth()->user();
    $defaultPrimary = $auth_user
        ? ($auth_user->role === 'customer'
            ? route('customer.requests.create')
            : ($auth_user->role === 'admin' ? route('admin.dashboard') : route('seller.dashboard')))
        : route('register');
    $primaryUrl = $primaryUrl ?? $defaultPrimary;
@endphp

<section class="py-12 sm:py-16 lg:py-20 bg-[#F8FAF9] border-t border-slate-200/80">
    <div class="container-custom">
        <div class="relative overflow-hidden rounded-3xl bg-[#071910] px-6 py-12 sm:px-12 sm:py-16 lg:py-20 text-center border border-emerald-900/60 shadow-xl">
            <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
                 style="background-image: radial-gradient(circle at 50% 0%, rgba(16, 185, 129, 0.22), transparent 58%), radial-gradient(circle at 85% 90%, rgba(163, 230, 53, 0.12), transparent 45%);"></div>
            <div class="absolute -right-24 -top-24 w-72 h-72 rounded-full border border-emerald-800/40 pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -left-24 -bottom-24 w-72 h-72 rounded-full border border-emerald-800/40 pointer-events-none" aria-hidden="true"></div>

            <div class="relative max-w-2xl mx-auto space-y-5">
                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight font-heading leading-[1.1] text-balance">
                    {{ $title }}
                </h2>
                @if($subtitle)
                    <p class="text-sm sm:text-base text-emerald-100/80 leading-relaxed max-w-xl mx-auto">
                        {{ $subtitle }}
                    </p>
                @endif
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-3">
                    <a href="{{ $primaryUrl }}" class="btn-accent btn-lg w-full sm:w-auto rounded-full text-slate-950 font-bold shadow-lg shadow-lime-400/10">
                        <span>{{ $primaryLabel }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    @if($secondaryLabel && $secondaryUrl)
                        <a href="{{ $secondaryUrl }}" class="btn w-full sm:w-auto rounded-full border border-emerald-700/80 bg-emerald-950/50 text-emerald-100 hover:bg-emerald-900/60">
                            {{ $secondaryLabel }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
