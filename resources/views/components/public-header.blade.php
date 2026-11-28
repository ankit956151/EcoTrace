<!-- Shared site header (public + customer account area) -->
<header class="sticky top-0 z-40 bg-white/85 backdrop-blur-xl border-b border-slate-200/80 shadow-[0_1px_3px_0_rgb(15_23_42/0.04)]">
    <div class="container-custom">
        <div class="flex items-center justify-between gap-4 h-16 sm:h-[4.5rem]">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center shrink-0 focus-visible:outline-emerald-600 rounded-lg" aria-label="EcoTrace Home">
                <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace — E-Waste Management System" width="180" height="40" class="h-8 sm:h-9 w-auto object-contain">
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 bg-slate-100/70 p-1 rounded-full border border-slate-200/70 text-[13px] font-semibold text-slate-600" aria-label="Primary navigation">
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
                       class="px-3.5 py-1.5 rounded-full transition-all duration-200 whitespace-nowrap {{ $active ? 'bg-white text-emerald-800 font-bold shadow-xs ring-1 ring-slate-200/80' : 'hover:text-emerald-800 hover:bg-white/60' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Header Actions -->
            <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                @auth
                    @php
                        $isCustomer = auth()->user()->role === 'customer';
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'seller' => route('seller.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold text-slate-700 hover:text-emerald-800 hover:bg-slate-100 transition">Dashboard</a>
                    @if($isCustomer)
                        <a href="{{ route('customer.requests.create') }}" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm shadow-emerald-900/15 transition">
                            <span>Request Pickup</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @else
                        <a href="{{ $dashRoute }}" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm shadow-emerald-900/15 transition">
                            <span>Open Portal</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold text-slate-700 hover:text-emerald-800 hover:bg-slate-100 transition">Log In</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm shadow-emerald-900/15 transition">
                        <span>Request Pickup</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" id="mobile-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu" class="lg:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 border border-slate-200/70 min-w-[44px] min-h-[44px] flex items-center justify-center shrink-0 transition">
                <svg data-icon="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
                <svg data-icon="close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile / Tablet Navigation Drawer -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200/80 bg-white/95 backdrop-blur-xl shadow-xl max-h-[calc(100dvh-4.5rem)] overflow-y-auto">
        <nav class="container-custom py-4 space-y-1" aria-label="Mobile navigation">
            @foreach($navLinks as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   @if($active) aria-current="page" @endif
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-base font-semibold min-h-[44px] transition {{ $active ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/70' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>{{ $item['label'] }}</span>
                    @if($active)
                        <span class="w-2 h-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach

            <div class="pt-4 mt-3 border-t border-slate-200/80 flex flex-col gap-2.5">
                @auth
                    @php
                        $isCustomer = auth()->user()->role === 'customer';
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'seller' => route('seller.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="btn-outline w-full justify-center rounded-full">Open Dashboard</a>
                    @if($isCustomer)
                        <a href="{{ route('customer.requests.create') }}" class="btn-primary w-full justify-center rounded-full">Request Pickup</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-outline w-full justify-center rounded-full">Log In</a>
                    <a href="{{ route('register') }}" class="btn-primary w-full justify-center rounded-full">Request Pickup</a>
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
