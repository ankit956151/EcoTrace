@extends('layouts.base')

@section('body')
@php
    $user = auth()->user();
    $partner = $user->partnerProfile;
    $isVerified = $partner?->verification_status === 'verified';
    $companyName = $partner?->company_name ?? $user->name ?? 'Partner';
    $initials = strtoupper(substr($companyName, 0, 2));

    $navGroups = [
        [
            'label' => 'Overview',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'seller.dashboard', 'pattern' => 'seller.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ],
        ],
        [
            'label' => 'Field Operations',
            'items' => [
                ['label' => 'Assigned Requests', 'route' => 'seller.requests.index', 'pattern' => ['seller.requests.*', 'seller.schedule', 'seller.history'], 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
            ],
        ],
        [
            'label' => 'Compliance & Account',
            'items' => [
                ['label' => 'Documents & Compliance', 'route' => 'seller.documents', 'pattern' => 'seller.documents', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['label' => 'Notifications', 'route' => 'seller.notifications', 'pattern' => 'seller.notifications', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                ['label' => 'Partner Profile', 'route' => 'seller.profile', 'pattern' => 'seller.profile', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ],
        ],
    ];
@endphp

<div class="h-screen h-[100dvh] flex overflow-hidden bg-slate-50">
    {{-- Mobile & Tablet Sidebar Backdrop Overlay --}}
    <div id="seller-sidebar-backdrop" class="fixed inset-0 bg-slate-950/60 z-40 hidden lg:hidden transition-opacity duration-150" aria-hidden="true"></div>

    {{-- Left Sidebar — Fixed on Desktop, Slide-Over Drawer on Mobile/Tablet --}}
    <aside id="seller-sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-60 xl:w-64 h-full flex flex-col shrink-0 bg-[#06130D] text-emerald-100/85 border-r border-emerald-900/70 shadow-xl lg:shadow-none -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out select-none overflow-hidden" aria-label="Partner Navigation Sidebar">
        {{-- Brand Header --}}
        <div class="h-14 flex items-center justify-between px-4 border-b border-emerald-900/70 shrink-0">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2.5 min-w-0 rounded-md focus-visible:outline-lime-300" aria-label="EcoTrace Partner Dashboard">
                <img src="{{ asset('images/brand/ecotrace-logo-dark.png') }}" alt="EcoTrace" width="144" height="48" class="h-7 w-auto object-contain">
                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider bg-emerald-900/90 text-lime-300 border border-emerald-800 shrink-0">Partner</span>
            </a>

            <button type="button" id="seller-drawer-close" class="lg:hidden w-10 h-10 rounded-md text-emerald-200/80 hover:text-white hover:bg-white/[0.08] flex items-center justify-center transition-colors cursor-pointer" aria-label="Close navigation drawer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        {{-- Navigation Groups --}}
        <nav class="flex-1 px-3 py-3 space-y-4 overflow-y-auto text-sm" aria-label="Sidebar navigation">
            @foreach($navGroups as $group)
                <div>
                    <p class="px-2.5 pb-1.5 text-[11px] font-medium uppercase tracking-wider text-emerald-300/60">{{ $group['label'] }}</p>
                    <ul class="space-y-0.5">
                        @foreach($group['items'] as $item)
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   @if($active) aria-current="page" @endif
                                   class="flex items-center gap-2.5 px-2.5 min-h-[40px] lg:min-h-[34px] py-1.5 rounded-md text-[13px] font-medium transition-colors duration-150 {{ $active ? 'bg-emerald-900/90 text-lime-300' : 'text-emerald-100/80 hover:text-white hover:bg-white/[0.06]' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-lime-300' : 'text-emerald-300/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"></path>
                                    </svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        {{-- Sidebar Footer: Partner Account & Sign Out --}}
        <div class="p-3 border-t border-emerald-900/70 shrink-0">
            <div class="flex items-center justify-between gap-2 p-2 rounded-md bg-white/[0.04] border border-emerald-900/80">
                <a href="{{ route('seller.profile') }}" class="flex items-center gap-2.5 min-w-0 flex-1 group" title="View Partner Profile">
                    <span class="w-8 h-8 rounded-md bg-lime-300 text-brand-950 font-semibold text-xs flex items-center justify-center shrink-0">
                        {{ $initials }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-white truncate leading-tight group-hover:text-lime-300 transition-colors">{{ $companyName }}</p>
                        <span class="text-[11px] text-emerald-200/70 block truncate">Collection Partner</span>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="w-9 h-9 lg:w-8 lg:h-8 flex items-center justify-center text-emerald-200/70 hover:text-rose-300 hover:bg-rose-950/60 rounded-md transition-colors cursor-pointer" title="Sign Out" aria-label="Sign Out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Right Side: Fixed Top Header + Independently Scrollable Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        {{-- Top Header --}}
        <header class="h-14 shrink-0 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="seller-drawer-toggle" class="lg:hidden w-10 h-10 rounded-md text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" aria-label="Toggle navigation drawer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div class="flex items-center gap-2 min-w-0 text-sm">
                    <span class="hidden sm:inline text-slate-400 font-medium">Partner Portal</span>
                    <span class="hidden sm:inline text-slate-300">/</span>
                    <p class="font-semibold text-slate-900 tracking-tight truncate">
                        @yield('page_title', 'Collection Partner Operations')
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if($isVerified)
                    <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        Verified Partner
                    </span>
                @else
                    <a href="{{ route('seller.documents') }}" class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        Verification Pending
                    </a>
                @endif

                <a href="{{ route('home') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   title="Open Public Website in new tab"
                   aria-label="Open Public Website in new tab"
                   class="h-8 px-2.5 rounded-md border border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900 text-xs font-medium inline-flex items-center justify-center gap-1.5 transition-colors">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span class="hidden sm:inline">Public Site</span>
                </a>

                <a href="{{ route('seller.notifications') }}"
                   class="w-8 h-8 rounded-md border border-slate-200 bg-white text-slate-600 hover:text-slate-900 hover:border-slate-300 flex items-center justify-center transition-colors"
                   title="Notifications"
                   aria-label="Notifications">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </a>

                {{-- Partner Profile Dropdown --}}
                <div class="relative">
                    <button type="button"
                            id="seller-profile-toggle"
                            data-toggle="dropdown"
                            data-target="seller-profile-menu"
                            aria-haspopup="true"
                            aria-label="Partner account menu"
                            class="flex items-center gap-2 pl-1.5 pr-2.5 h-8 rounded-md border border-slate-200 bg-white hover:bg-slate-50 transition-colors cursor-pointer">
                        <span class="w-5 h-5 rounded bg-emerald-100 text-brand-800 font-semibold text-[11px] flex items-center justify-center shrink-0" aria-hidden="true">
                            {{ $initials }}
                        </span>
                        <span class="hidden md:inline-block text-xs font-medium text-slate-800 max-w-[120px] truncate text-left">
                            {{ $companyName }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div id="seller-profile-menu" class="dropdown-menu hidden absolute right-0 mt-1.5 w-56 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50 text-xs">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="font-bold text-slate-900 truncate">{{ $companyName }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $isVerified ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ ucfirst($partner?->verification_status ?? 'pending') }} partner
                            </span>
                        </div>
                        <a href="{{ route('seller.profile') }}" class="flex items-center gap-2.5 px-4 py-2 font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Partner Profile
                        </a>
                        <a href="{{ route('seller.documents') }}" class="flex items-center gap-2.5 px-4 py-2 font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Compliance Documents
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2 font-semibold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Independently Scrollable Main Content --}}
        <main id="main-content" class="flex-1 overflow-y-auto overflow-x-hidden min-h-0 bg-slate-50 admin-scrollbar">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
                @if(session('success'))
                    <div role="status" class="alert-box mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between gap-3 text-sm font-medium shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 font-bold text-lg leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="alert-box mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between gap-3 text-sm font-medium shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="text-rose-700 hover:text-rose-900 font-bold text-lg leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Seller Drawer Controller --}}
<script>
    (function () {
        const sidebar = document.getElementById('seller-sidebar');
        const backdrop = document.getElementById('seller-sidebar-backdrop');
        const toggleBtn = document.getElementById('seller-drawer-toggle');
        const closeBtn = document.getElementById('seller-drawer-close');

        function openDrawer() {
            if (!sidebar || !backdrop) return;
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeDrawer() {
            if (!sidebar || !backdrop) return;
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                openDrawer();
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                closeDrawer();
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', closeDrawer);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                closeDrawer();
                if (toggleBtn) toggleBtn.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                closeDrawer();
            }
        });
    })();
</script>
@endsection
