@extends('layouts.base')

@section('body')
<div class="h-screen h-[100dvh] flex overflow-hidden bg-[#F8FAF7]">
    <!-- Mobile & Tablet Sidebar Backdrop Overlay -->
    <div id="seller-sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-200 ease-in-out" aria-hidden="true"></div>

    <!-- Left Sidebar â€” Fixed & Non-Scrolling -->
    <aside id="seller-sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 h-full flex flex-col flex-shrink-0 bg-white text-slate-700 border-r border-slate-200/90 shadow-2xl lg:shadow-none -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out select-none overflow-hidden" aria-label="Partner Navigation Sidebar">
        <!-- Brand Header with Pure Transparent Logo -->
        <div class="h-16 flex items-center justify-between px-5 border-b border-slate-200/90 bg-white flex-shrink-0">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center space-x-2 group rounded-lg" aria-label="EcoTrace Partner Dashboard">
                <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" class="h-9 w-auto max-w-[170px] object-contain group-hover:opacity-90 transition-opacity">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded">Partner</span>
            </a>
            <!-- Mobile Close Button -->
            <button type="button" id="seller-drawer-close" class="lg:hidden p-2.5 min-w-[44px] min-h-[44px] rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" aria-label="Close navigation drawer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links (Compact, Structured & Non-Scrolling) -->
        <nav class="flex-1 px-3 py-3 space-y-3 overflow-y-auto flex flex-col justify-between text-xs font-medium">
            <div class="space-y-3">
                <!-- Group 1: Overview -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Overview</div>
                    <a href="{{ route('seller.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.dashboard') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.dashboard') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <!-- Group 2: Operations & Field Logistics -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Field Operations</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('seller.requests.index') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.requests.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.requests.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <span>Assigned Requests</span>
                        </a>
                        <a href="{{ route('seller.schedule') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.schedule') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.schedule') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Pickup Schedule</span>
                        </a>
                        <a href="{{ route('seller.history') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.history') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.history') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Collection History</span>
                        </a>
                    </div>
                </div>

                <!-- Group 3: Compliance & Organization -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Compliance & Account</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('seller.documents') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.documents') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.documents') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>Documents & Compliance</span>
                        </a>
                        <a href="{{ route('seller.notifications') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.notifications') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.notifications') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            <span>Notifications</span>
                        </a>
                        <a href="{{ route('seller.profile') }}" class="flex items-center px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('seller.profile') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('seller.profile') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span>Partner Profile</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Partner User & Quick Sign Out Footer -->
        <div class="p-3 border-t border-slate-200/90 bg-white flex-shrink-0">
            <div class="flex items-center justify-between gap-2 p-1.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-slate-100/70 transition-colors">
                <a href="{{ route('seller.profile') }}" class="flex items-center space-x-2.5 min-w-0 flex-1 group" title="View Partner Profile">
                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-brand-700 border border-emerald-200 font-bold text-xs flex items-center justify-center flex-shrink-0 group-hover:bg-brand-700 group-hover:text-white transition-colors">
                        {{ strtoupper(substr(auth()->user()->name ?? 'PA', 0, 2)) }}
                    </span>
                    <div class="truncate">
                        <p class="text-xs font-semibold text-slate-900 truncate leading-tight group-hover:text-brand-700 transition-colors">{{ auth()->user()->partnerProfile?->company_name ?? auth()->user()->name }}</p>
                        <span class="text-[10px] text-emerald-700 font-medium block truncate">Collection Partner</span>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors flex-shrink-0" title="Sign Out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Workspace: Starts after the sidebar on desktop -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        <!-- Fixed Top Header -->
        <header class="h-16 flex-shrink-0 bg-white border-b border-slate-200/90 px-4 sm:px-6 flex items-center justify-between z-30 shadow-sm">
            <div class="flex items-center space-x-3 sm:space-x-4 min-w-0">
                <!-- Sidebar Hamburger Button (Mobile & Tablet) -->
                <button type="button" id="seller-drawer-toggle" class="lg:hidden p-2.5 min-w-[44px] min-h-[44px] rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" aria-label="Toggle navigation drawer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div class="min-w-0">
                    <p class="text-sm sm:text-base font-bold text-slate-900 tracking-tight leading-tight truncate">
                        @yield('page_title', 'Collection Partner Operations')
                    </p>
                    <div class="hidden sm:flex items-center space-x-1.5 text-[11px] text-slate-500 font-medium">
                        <span>Partner Logistics Portal</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                @php
                    $isVerified = auth()->user()->partnerProfile?->verification_status === 'verified';
                @endphp
                @if($isVerified)
                    <span class="hidden md:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Verified Partner
                    </span>
                @else
                    <span class="hidden md:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-amber-500 animate-pulse"></span>
                        Verification Pending
                    </span>
                @endif

                <!-- Quick View Public Site Link -->
                <a href="{{ route('home') }}" target="_blank" class="btn-ghost btn-sm text-xs hidden sm:inline-flex items-center space-x-1 text-slate-600 hover:text-emerald-700" title="Open Public Website in new tab">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>Public Site</span>
                </a>

                <!-- System Notifications Icon Link -->
                <a href="{{ route('seller.notifications') }}" class="p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors" title="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </a>

                <!-- Partner Profile Dropdown -->
                <div class="relative">
                    <button type="button" id="seller-profile-toggle" data-toggle="dropdown" data-target="seller-profile-menu" class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-brand-700 font-bold text-xs flex items-center justify-center border border-emerald-200 shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name ?? 'PA', 0, 2)) }}
                        </span>
                        <span class="hidden md:inline-block text-xs font-semibold text-slate-800 max-w-[110px] truncate text-left">
                            {{ auth()->user()->partnerProfile?->company_name ?? auth()->user()->name }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="seller-profile-menu" class="dropdown-menu hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200/90 py-1.5 z-50 text-xs">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="font-bold text-slate-900 truncate">{{ auth()->user()->partnerProfile?->company_name ?? auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">{{ ucfirst(auth()->user()->partnerProfile?->verification_status ?? 'pending') }} partner</span>
                        </div>
                        <a href="{{ route('seller.profile') }}" class="flex items-center px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Partner Profile
                        </a>
                        <a href="{{ route('seller.documents') }}" class="flex items-center px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Compliance Documents
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-rose-600 hover:bg-rose-50 transition-colors">
                                <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Independently Vertically Scrollable Content Area -->
        <main id="main-content" class="flex-1 overflow-y-auto min-h-0 bg-[#F8FAF7] admin-scrollbar">
            <!-- Flash Messages -->
            <div class="px-4 sm:px-6 lg:px-8 pt-4 w-full max-w-[1680px] mx-auto">
                @if(session('success'))
                    <div role="status" class="alert-box mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between gap-3 text-xs font-medium shadow-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="p-2 -m-2 text-emerald-700 hover:text-emerald-900 font-bold text-lg leading-none" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="alert-box mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between gap-3 text-xs font-medium shadow-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="p-2 -m-2 text-rose-700 hover:text-rose-900 font-bold text-lg leading-none" aria-label="Dismiss message">&times;</button>
                    </div>
                @endif
            </div>

            <!-- Page View Content -->
            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<!-- Seller Drawer & UI Enhancement Controller -->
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

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                closeDrawer();
            }
        });

        // Close drawer on desktop resize
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                closeDrawer();
            }
        });
    })();
</script>
@endsection
