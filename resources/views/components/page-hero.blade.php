@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
])

<section class="relative overflow-hidden bg-gradient-to-b from-[#EFF6F1] via-[#F5F9F6] to-[#F8FAF9] border-b border-emerald-100/80">
    <!-- Subtle architectural grid & ambient glow -->
    <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
         style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute -top-24 right-0 w-96 h-96 rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="container-custom relative py-12 sm:py-16 lg:py-20">
        <div class="max-w-3xl">
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance">
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    {{ $subtitle }}
                </p>
            @endif
            @if(isset($actions))
                <div class="mt-7 flex flex-col sm:flex-row gap-3">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</section>
