@extends('layouts.base')

@section('body')
<div class="h-screen h-[100dvh] flex overflow-hidden bg-[#F8FAF7]">
    <!-- Mobile & Tablet Sidebar Backdrop Overlay -->
    <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-200 ease-in-out" aria-hidden="true"></div>

    <!-- Left Sidebar â€” Fixed & Non-Scrolling -->
    <aside id="admin-sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 h-full flex flex-col flex-shrink-0 bg-white text-slate-700 border-r border-slate-200/90 shadow-2xl lg:shadow-none -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out select-none overflow-hidden" aria-label="Admin Navigation Sidebar">
        <!-- Brand Header with Pure Transparent Logo (Zero Extra Text) -->
        <div class="h-16 flex items-center justify-between px-5 border-b border-slate-200/90 bg-white flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center group rounded-lg" aria-label="EcoTrace Admin Dashboard">
                <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" class="h-9 w-auto max-w-[195px] object-contain group-hover:opacity-90 transition-opacity">
            </a>
            <!-- Mobile Close Button -->
            <button type="button" id="admin-drawer-close" class="lg:hidden p-2.5 min-w-[44px] min-h-[44px] rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" aria-label="Close navigation drawer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links (Compact, Structured & Non-Scrolling) -->
        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto flex flex-col justify-between text-xs font-medium">
            <div class="space-y-3">
                <!-- Group 1: Overview -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Overview</div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <!-- Group 2: Operations & Logistics -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Operations & Logistics</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.requests.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.requests.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.requests.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <span>Collection Requests</span>
                        </a>
                        <a href="{{ route('admin.assignments.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.assignments.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.assignments.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            <span>Assignments</span>
                        </a>
                        <a href="{{ route('admin.tracking.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.tracking.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.tracking.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Collection Tracking</span>
                        </a>
                        <a href="{{ route('admin.outcomes.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.outcomes.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.outcomes.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span>Recycling Outcomes</span>
                        </a>
                        <a href="{{ route('admin.leads.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.leads.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.leads.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            <span>Chatbot Leads</span>
                        </a>
                    </div>
                </div>

                <!-- Group 3: Network & Directory -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Network & Directory</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.partners.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.partners.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.partners.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            <span>Collection Partners</span>
                        </a>
                        <a href="{{ route('admin.verifications.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.verifications.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.verifications.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <span>Partner Verification</span>
                        </a>
                        <a href="{{ route('admin.customers.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.customers.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <span>Customers</span>
                        </a>
                    </div>
                </div>

                <!-- Group 4: System & Governance -->
                <div>
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">System & Governance</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            <span>Reports & Analytics</span>
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.notifications.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.notifications.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            <span>System Notifications</span>
                        </a>
                        <a href="{{ route('admin.gallery.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.gallery.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.gallery.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Gallery Manager</span>
                        </a>
                        <a href="{{ route('admin.blog.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.blog.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.blog.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            <span>Blog Articles</span>
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                            <span>System Settings</span>
                        </a>
                        <a href="{{ route('admin.profile') }}" class="flex items-center px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.profile') ? 'bg-brand-700 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 mr-2.5 flex-shrink-0 {{ request()->routeIs('admin.profile') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span>Admin Profile</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Admin Account & Quick Sign Out Footer -->
        <div class="p-3 border-t border-slate-200/90 bg-white flex-shrink-0">
            <div class="flex items-center justify-between gap-2 p-1.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-slate-100/70 transition-colors">
                <a href="{{ route('admin.profile') }}" class="flex items-center space-x-2.5 min-w-0 flex-1 group" title="View Admin Profile">
                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-brand-700 border border-emerald-200 font-bold text-xs flex items-center justify-center flex-shrink-0 group-hover:bg-brand-700 group-hover:text-white transition-colors">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </span>
                    <div class="truncate">
                        <p class="text-xs font-semibold text-slate-900 truncate leading-tight group-hover:text-brand-700 transition-colors">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <span class="text-[10px] text-emerald-700 font-medium block truncate">Super Admin</span>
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
                <button type="button" id="admin-drawer-toggle" class="lg:hidden p-2.5 min-w-[44px] min-h-[44px] rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" aria-label="Toggle navigation drawer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div class="min-w-0">
                    <p class="text-sm sm:text-base font-bold text-slate-900 tracking-tight leading-tight truncate">
                        @yield('page_title', 'Administrative Overview')
                    </p>
                    <div class="hidden sm:flex items-center space-x-1.5 text-[11px] text-slate-500 font-medium">
                        <span>EcoTrace Control</span>
                        <span>&bull;</span>
                        <span class="text-emerald-700 font-semibold">Active Session</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                <!-- Live Platform Status Indicator -->
                <span class="hidden md:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Platform Active
                </span>

                <!-- Quick View Public Site Link -->
                <a href="{{ route('home') }}" target="_blank" class="btn-ghost btn-sm text-xs hidden sm:inline-flex items-center space-x-1 text-slate-600 hover:text-emerald-700" title="Open Public Website in new tab">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>Public Site</span>
                </a>

                <!-- System Notifications Icon Link -->
                <a href="{{ route('admin.notifications.index') }}" class="relative p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors" title="System Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                </a>

                <!-- Admin Profile Dropdown -->
                <div class="relative">
                    <button type="button" id="admin-profile-toggle" data-toggle="dropdown" data-target="admin-profile-menu" class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-brand-700 font-bold text-xs flex items-center justify-center border border-emerald-200 shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                        </span>
                        <span class="hidden md:inline-block text-xs font-semibold text-slate-800 max-w-[110px] truncate text-left">
                            {{ auth()->user()->name ?? 'Admin' }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="admin-profile-menu" class="dropdown-menu hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200/90 py-1.5 z-50 text-xs">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email ?? 'admin@ecotrace.test' }}</p>
                            <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">System Admin</span>
                        </div>
                        <a href="{{ route('admin.profile') }}" class="flex items-center px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Admin Profile
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-brand-700 transition-colors">
                            <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                            System Settings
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
                    <div class="alert-box mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between text-xs font-medium shadow-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 font-bold text-lg leading-none">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-box mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between text-xs font-medium shadow-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" data-dismiss="alert" class="text-rose-700 hover:text-rose-900 font-bold text-lg leading-none">&times;</button>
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

<!-- Admin Drawer & UI Enhancement Controller -->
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
