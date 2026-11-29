{{-- Shared public site header (matches EcoTrace dark-forest theme & cursor glow) --}}
<header class="sticky top-0 z-40 bg-[#06130D]/95 backdrop-blur-md text-white border-b border-emerald-900/70 shadow-sm cursor-glow-surface" data-cursor-glow>
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="cursor-glow-orb"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 h-16">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center shrink-0 rounded-lg focus-visible:outline-lime-300 transition-transform duration-200 hover:scale-[1.02]" aria-label="EcoTrace Home">
                <img src="{{ asset('images/brand/ecotrace-logo-dark.png') }}" alt="EcoTrace — E-Waste Management System" width="160" height="53" class="h-8 sm:h-9 w-auto object-contain">
            </a>

            {{-- Desktop Navigation Links --}}
            <nav class="hidden lg:flex items-center gap-1 bg-white/[0.05] p-1 rounded-full border border-emerald-800/80 text-xs xl:text-sm font-semibold" aria-label="Primary navigation">
                @php
                    $navLinks = [
                        ['route' => 'home', 'match' => 'home', 'label' => 'Home'],
                        ['route' => 'about', 'match' => 'about', 'label' => 'About'],
                        ['route' => 'services', 'match' => 'services', 'label' => 'Services'],
                        ['route' => 'how-it-works', 'match' => 'how-it-works', 'label' => 'How It Works'],
                        ['route' => 'gallery', 'match' => 'gallery', 'label' => 'Gallery'],
                        ['route' => 'blog.index', 'match' => 'blog.*', 'label' => 'Blog'],
                        ['route' => 'contact', 'match' => 'contact', 'label' => 'Contact'],
                    ];
                @endphp
                @foreach($navLinks as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       class="px-3 xl:px-3.5 py-1.5 min-h-[34px] inline-flex items-center rounded-full transition-all duration-200 whitespace-nowrap active:scale-[0.98] {{ $active ? 'bg-emerald-900 text-lime-300 ring-1 ring-lime-300/30 shadow-xs' : 'text-emerald-100/80 hover:text-white hover:bg-white/[0.08]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Header Actions --}}
            <div class="hidden sm:flex items-center gap-2 shrink-0">
                @auth
                    @php
                        $isCustomer = auth()->user()->role === 'customer';
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'seller' => route('seller.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-full text-xs sm:text-sm font-semibold text-emerald-100 border border-emerald-800/80 bg-white/[0.04] hover:bg-white/[0.1] hover:text-white transition-all duration-200 active:scale-[0.98]">
                        Dashboard
                    </a>
                    @if($isCustomer)
                        <a href="{{ route('customer.requests.create') }}" class="group inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full text-xs sm:text-sm font-bold text-brand-950 bg-lime-300 hover:bg-lime-200 shadow-xs transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98]">
                            <span>Request Pickup</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @else
                        <a href="{{ $dashRoute }}" class="group inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full text-xs sm:text-sm font-bold text-brand-950 bg-lime-300 hover:bg-lime-200 shadow-xs transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98]">
                            <span>Open Portal</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-full text-xs sm:text-sm font-semibold text-emerald-100 border border-emerald-800/80 bg-white/[0.04] hover:bg-white/[0.1] hover:text-white transition-all duration-200 active:scale-[0.98]">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="group inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full text-xs sm:text-sm font-bold text-brand-950 bg-lime-300 hover:bg-lime-200 shadow-xs transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98]">
                        <span>Request Pickup</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <button type="button" id="mobile-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu" class="lg:hidden p-2.5 rounded-xl text-emerald-100 hover:bg-white/[0.08] border border-emerald-800/80 min-w-[44px] min-h-[44px] flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                <svg data-icon="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
                <svg data-icon="close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile / Tablet Navigation Drawer --}}
    <div id="mobile-menu" class="hidden lg:hidden relative z-10 border-t border-emerald-900/70 bg-[#06130D]/98 backdrop-blur-xl shadow-xl max-h-[calc(100dvh-4rem)] overflow-y-auto">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 py-4 space-y-1" aria-label="Mobile navigation">
            @foreach($navLinks as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   @if($active) aria-current="page" @endif
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold min-h-[44px] transition-colors {{ $active ? 'bg-emerald-900/90 text-lime-300 border border-lime-300/20' : 'text-emerald-100/85 hover:bg-white/[0.06] hover:text-white' }}">
                    <span>{{ $item['label'] }}</span>
                    @if($active)
                        <span class="w-2 h-2 rounded-full bg-lime-300" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach

            <div class="pt-4 mt-3 border-t border-emerald-900/70 flex flex-col gap-2.5">
                @auth
                    @php
                        $isCustomer = auth()->user()->role === 'customer';
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'seller' => route('seller.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="inline-flex items-center justify-center min-h-[44px] rounded-full border border-emerald-800 text-emerald-100 hover:bg-white/[0.08] text-sm font-semibold w-full">Open Dashboard</a>
                    @if($isCustomer)
                        <a href="{{ route('customer.requests.create') }}" class="inline-flex items-center justify-center min-h-[44px] rounded-full bg-lime-300 text-brand-950 hover:bg-lime-200 text-sm font-bold w-full">Request Pickup</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[44px] rounded-full border border-emerald-800 text-emerald-100 hover:bg-white/[0.08] text-sm font-semibold w-full">Log In</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] rounded-full bg-lime-300 text-brand-950 hover:bg-lime-200 text-sm font-bold w-full">Request Pickup</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (toggleBtn && mobileMenu) {
            const openIcon = toggleBtn.querySelector('[data-icon="open"]');
            const closeIcon = toggleBtn.querySelector('[data-icon="close"]');
            const setOpen = function(open) {
                mobileMenu.classList.toggle('hidden', !open);
                toggleBtn.setAttribute('aria-expanded', String(open));
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden', open);
                    closeIcon.classList.toggle('hidden', !open);
                }
            };
            toggleBtn.addEventListener('click', function() {
                setOpen(mobileMenu.classList.contains('hidden'));
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                    setOpen(false);
                    toggleBtn.focus();
                }
            });
            mobileMenu.addEventListener('click', function (e) {
                if (e.target.closest('a')) {
                    setOpen(false);
                }
            });
        }
    });
</script>
