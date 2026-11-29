@extends('layouts.base')

@section('body')
@php
    $adminUser = auth()->user();
    $adminName = $adminUser->name ?? 'Administrator';
    $adminInitials = strtoupper(substr($adminName, 0, 2));

    $navGroups = [
        [
            'label' => 'Overview',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ],
        ],
        [
            'label' => 'Operations',
            'items' => [
                ['label' => 'Collection Requests', 'route' => 'admin.requests.index', 'pattern' => ['admin.requests.*', 'admin.assignments.*', 'admin.tracking.*'], 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                ['label' => 'Recycling Outcomes', 'route' => 'admin.outcomes.index', 'pattern' => 'admin.outcomes.*', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ['label' => 'Chatbot Leads', 'route' => 'admin.leads.index', 'pattern' => 'admin.leads.*', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
            ],
        ],
        [
            'label' => 'Directory',
            'items' => [
                ['label' => 'Collection Partners', 'route' => 'admin.partners.index', 'pattern' => ['admin.partners.*', 'admin.verifications.*'], 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['label' => 'Customers', 'route' => 'admin.customers.index', 'pattern' => 'admin.customers.*', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ],
        ],
        [
            'label' => 'Content & Analytics',
            'items' => [
                ['label' => 'Reports & Analytics', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['label' => 'Gallery Manager', 'route' => 'admin.gallery.index', 'pattern' => 'admin.gallery.*', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['label' => 'Blog Articles', 'route' => 'admin.blog.index', 'pattern' => 'admin.blog.*', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
            ],
        ],
    ];
@endphp

<div class="h-screen h-[100dvh] flex overflow-hidden bg-[#F8FAF7]">
    {{-- Mobile & Tablet Sidebar Backdrop Overlay --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-200 ease-in-out" aria-hidden="true"></div>

    {{-- Left Sidebar — Fixed on Desktop, Slide-Over Drawer on Mobile/Tablet --}}
    <aside id="admin-sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 h-full flex flex-col shrink-0 bg-[#06130D] text-emerald-100/85 border-r border-emerald-900/70 shadow-2xl lg:shadow-none -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out select-none overflow-hidden" aria-label="Admin Navigation Sidebar">
        {{-- Brand Header --}}
        <div class="h-14 xl:h-16 flex items-center justify-between px-4 border-b border-emerald-900/70 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 min-w-0 rounded-lg focus-visible:outline-lime-300" aria-label="EcoTrace Admin Dashboard">
                <img src="{{ asset('images/brand/ecotrace-logo-dark.png') }}" alt="EcoTrace" width="144" height="48" class="h-7 xl:h-8 w-auto object-contain">
                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-900/90 text-lime-300 border border-emerald-800 shrink-0">Admin</span>
            </a>

            <button type="button" id="admin-drawer-close" class="lg:hidden w-11 h-11 rounded-xl text-emerald-200/80 hover:text-white hover:bg-white/[0.08] flex items-center justify-center transition-colors cursor-pointer" aria-label="Close navigation drawer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        {{-- Navigation Groups (Compact vertical rhythm on PC so all 12 items fit without scrolling) --}}
        <nav class="flex-1 px-3 py-2.5 lg:py-2 2xl:py-3 space-y-4 lg:space-y-2.5 2xl:space-y-3.5 overflow-y-auto lg:overflow-y-visible text-sm font-medium" aria-label="Sidebar navigation">
            @foreach($navGroups as $group)
                <div>
                    <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">{{ $group['label'] }}</p>
                    <ul class="space-y-1 lg:space-y-0.5">
                        @foreach($group['items'] as $item)
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   @if($active) aria-current="page" @endif
                                   class="flex items-center gap-2.5 px-3 min-h-[44px] lg:min-h-[32px] 2xl:min-h-[36px] py-1 rounded-lg lg:rounded-lg text-xs font-semibold transition-colors duration-150 {{ $active ? 'bg-emerald-900/90 text-lime-300 ring-1 ring-lime-300/25' : 'text-emerald-100/80 hover:text-white hover:bg-white/[0.06]' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-lime-300' : 'text-emerald-300/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                                    </svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        {{-- Sidebar Footer: Admin Account & Sign Out --}}
        <div class="p-2.5 border-t border-emerald-900/70 shrink-0">
            <div class="flex items-center justify-between gap-2 p-1.5 rounded-xl bg-white/[0.04] border border-emerald-900/80">
                <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 min-w-0 flex-1 group" title="View Admin Profile">
                    <span class="w-8 h-8 rounded-lg bg-lime-300 text-brand-950 font-extrabold text-xs flex items-center justify-center shrink-0">
                        {{ $adminInitials }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate leading-tight group-hover:text-lime-300 transition-colors">{{ $adminName }}</p>
                        <span class="text-[10px] text-emerald-200/70 block truncate">System Admin</span>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="w-10 h-10 lg:w-8 lg:h-8 flex items-center justify-center text-emerald-200/70 hover:text-rose-300 hover:bg-rose-950/60 rounded-lg transition-colors cursor-pointer" title="Sign Out" aria-label="Sign Out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Right Side: Fixed Top Header + Independently Scrollable Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        <header class="h-16 shrink-0 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="admin-drawer-toggle" class="lg:hidden w-11 h-11 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" aria-label="Toggle navigation drawer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div class="min-w-0">
                    <p class="text-sm sm:text-base font-bold text-slate-900 tracking-tight leading-tight truncate">
                        @yield('page_title', 'Administrative Overview')
                    </p>
                    <p class="hidden sm:block text-[11px] text-slate-500 font-medium">EcoTrace Control Panel</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    Live Platform
                </span>

                <a href="{{ route('home') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   title="Open Public Website in new tab"
                   aria-label="Open Public Website in new tab"
                   class="w-10 h-10 sm:w-auto sm:px-3 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span class="hidden sm:inline">Public Site</span>
                </a>

                <a href="{{ route('admin.notifications.index') }}"
                   class="w-11 h-11 sm:w-10 sm:h-10 rounded-full text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition-colors"
                   title="System Notifications"
                   aria-label="System Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </a>

                {{-- Admin Profile Dropdown --}}
                <div class="relative">
                    <button type="button"
                            id="admin-profile-toggle"
                            data-toggle="dropdown"
                            data-target="admin-profile-menu"
                            aria-haspopup="true"
                            aria-label="Admin account menu"
                            class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 min-h-[40px] rounded-full border border-slate-200 bg-white hover:bg-slate-50 transition-colors cursor-pointer">
                        <span class="w-7 h-7 rounded-full bg-emerald-100 text-brand-800 font-bold text-xs flex items-center justify-center shrink-0" aria-hidden="true">
                            {{ $adminInitials }}
                        </span>
                        <span class="hidden md:inline-block text-xs font-semibold text-slate-800 max-w-[120px] truncate text-left">
                            {{ $adminName }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div id="admin-profile-menu" class="dropdown-menu hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200/90 py-1.5 z-50 text-xs">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="font-bold text-slate-900 truncate">{{ $adminName }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $adminUser->email ?? 'admin@ecotrace.test' }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">System Admin</span>
                        </div>
                        <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-4 py-2 font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Admin Profile
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-4 py-2 font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                            System Settings
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="flex items-center gap-2.5 px-4 py-2 font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            Notifications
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
        <main id="main-content" class="flex-1 overflow-y-auto min-h-0 bg-[#F8FAF7] admin-scrollbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                @if(session('success'))
                    <div role="status" class="alert-box mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between gap-3 text-sm font-medium shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 font-bold text-lg leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="alert-box mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between gap-3 text-sm font-medium shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="text-rose-700 hover:text-rose-900 font-bold text-lg leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Admin Drawer Controller --}}
<script>
    (function () {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        const toggleBtn = document.getElementById('admin-drawer-toggle');
        const closeBtn = document.getElementById('admin-drawer-close');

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
