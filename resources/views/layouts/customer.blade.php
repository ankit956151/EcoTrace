@extends('layouts.base')

@section('body')
@php
    $accountNav = [
        ['label' => 'Overview', 'route' => 'customer.dashboard', 'pattern' => 'customer.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Orders', 'route' => 'customer.requests.index', 'pattern' => 'customer.requests.*', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['label' => 'Certificates', 'route' => 'customer.history', 'pattern' => 'customer.history*', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ['label' => 'Alerts', 'route' => 'customer.notifications', 'pattern' => 'customer.notifications', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
        ['label' => 'Profile', 'route' => 'customer.profile', 'pattern' => 'customer.profile', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ];
    $user = auth()->user();
    $initials = strtoupper(substr($user->name, 0, 2));
@endphp

<div class="min-h-screen flex flex-col bg-[#F8FAF7]">
    {{-- Unified Dark-Forest Customer Portal Header (matches Footer bg-brand-950) --}}
    <header class="sticky top-0 z-40 bg-brand-950/95 backdrop-blur-md text-white border-b border-emerald-900/70 shadow-sm cursor-glow-surface" data-cursor-glow>
        <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
            <div class="cursor-glow-orb"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-3 xl:gap-4">
                {{-- Left: Brand Logo + Desktop Account Tabs --}}
                <div class="flex items-center gap-4 xl:gap-6 min-w-0">
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center shrink-0 rounded-lg focus-visible:outline-lime-300 transition-transform duration-200 hover:scale-[1.02]" aria-label="EcoTrace Account Home">
                        <img src="{{ asset('images/brand/ecotrace-logo-dark.png') }}" alt="EcoTrace" width="150" height="50" class="h-8 sm:h-9 w-auto object-contain">
                    </a>

                    <nav class="hidden lg:flex items-center gap-1" aria-label="Account navigation">
                        @foreach($accountNav as $item)
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <a href="{{ route($item['route']) }}"
                               @if($active) aria-current="page" @endif
                               class="inline-flex items-center gap-2 px-3 xl:px-3.5 py-2 min-h-[40px] rounded-full text-xs xl:text-sm font-semibold whitespace-nowrap transition-all duration-200 active:scale-[0.98] {{ $active ? 'bg-emerald-900/90 text-lime-300 ring-1 ring-lime-300/30 shadow-xs' : 'text-emerald-100/80 hover:text-white hover:bg-white/[0.08]' }}">
                                <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-lime-300' : 'text-emerald-300/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                {{-- Top-Right Corner: Main Site Link + Primary CTA + Alerts + User Account Menu --}}
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('home') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       title="Open main EcoTrace website in new tab"
                       aria-label="Open main EcoTrace website in new tab"
                       class="group inline-flex items-center justify-center gap-1.5 px-3 py-2 min-h-[40px] rounded-full border border-emerald-800/90 bg-white/[0.04] text-emerald-100 hover:border-lime-300/60 hover:bg-white/[0.1] hover:text-white text-xs font-semibold transition-all duration-200 active:scale-[0.98]">
                        <span class="hidden sm:inline">Main Site</span>
                        <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>

                    <a href="{{ route('customer.requests.create') }}"
                       title="Request Pickup"
                       aria-label="Request Pickup"
                       class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 min-h-[40px] rounded-full bg-lime-300 hover:bg-lime-200 text-brand-950 text-xs sm:text-sm font-bold shadow-xs transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98]">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">Request Pickup</span>
                    </a>

                    <a href="{{ route('customer.notifications') }}"
                       title="Notifications"
                       aria-label="Notifications"
                       class="w-10 h-10 rounded-full text-emerald-200/80 hover:bg-white/[0.08] hover:text-white flex items-center justify-center transition-all duration-200 active:scale-[0.96]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </a>

                    {{-- User Identity & Account Dropdown --}}
                    <div class="relative">
                        <button type="button"
                                data-toggle="dropdown"
                                data-target="customer-user-menu"
                                aria-haspopup="true"
                                aria-label="Account menu for {{ $user->name }}"
                                class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 min-h-[40px] rounded-full border border-emerald-800/90 bg-white/[0.06] hover:bg-white/[0.12] hover:border-emerald-700 transition-all duration-200 cursor-pointer active:scale-[0.98]">
                            <span class="w-7 h-7 rounded-full bg-lime-300 text-brand-950 text-[11px] font-extrabold flex items-center justify-center shrink-0" aria-hidden="true">
                                {{ $initials }}
                            </span>
                            <div class="hidden xl:flex flex-col items-start text-left max-w-[160px] min-w-0">
                                <span class="text-xs font-semibold text-white truncate w-full leading-tight">{{ $user->name }}</span>
                                <span class="text-[11px] text-emerald-200/75 truncate w-full leading-tight">{{ $user->email }}</span>
                            </div>
                            <svg class="w-3.5 h-3.5 text-emerald-300/80 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div id="customer-user-menu" class="dropdown-menu hidden absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-slate-200/90 shadow-xl py-2 z-50 text-slate-800">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $user->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-800 transition-colors">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Profile &amp; Address
                                </a>
                                <a href="{{ route('customer.requests.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-800 transition-colors">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    My Orders
                                </a>
                                <a href="{{ route('customer.history') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-800 transition-colors">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    Certificates &amp; History
                                </a>
                                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-brand-800 transition-colors">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                        Main Website
                                    </span>
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            </div>
                            <div class="pt-1 mt-1 border-t border-slate-100">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 text-left cursor-pointer transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mobile & Tablet Account Tabs (< 1024px) --}}
            <nav class="lg:hidden flex items-center gap-1 overflow-x-auto border-t border-emerald-900/70 -mx-4 px-4 sm:-mx-6 sm:px-6" aria-label="Mobile account navigation">
                @foreach($accountNav as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       class="inline-flex items-center gap-1.5 px-3 min-h-[44px] text-xs font-semibold whitespace-nowrap border-b-2 transition-colors shrink-0 {{ $active ? 'border-lime-300 text-lime-300' : 'border-transparent text-emerald-100/75 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-lime-300' : 'text-emerald-300/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            {{-- Flash Notifications --}}
            @if(session('success'))
                <div class="alert-box mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm text-sm font-medium" role="status">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 text-xl leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-box mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm text-sm font-medium" role="alert">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" data-dismiss="alert" class="text-rose-700 hover:text-rose-900 text-xl leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss">&times;</button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    {{-- Unified Deep-Forest Footer (matches Header bg-brand-950) with Cursor Glow & Staggered Reveal --}}
    <footer class="relative overflow-hidden bg-brand-950 text-emerald-100/80 border-t border-emerald-900/70 mt-auto cursor-glow-surface" data-cursor-glow>
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgb(163 230 53 / 0.04) 1px, transparent 1px), linear-gradient(to bottom, rgb(163 230 53 / 0.04) 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="cursor-glow-orb" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
                {{-- Col 1: Brand & Compliance --}}
                <div class="lg:col-span-4 space-y-4 footer-reveal" data-footer-col style="--reveal-delay: 0ms;">
                    <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center rounded-lg focus-visible:outline-lime-300 transition-transform duration-200 hover:scale-[1.02]" aria-label="EcoTrace Account Home">
                        <img src="{{ asset('images/brand/ecotrace-logo-dark.png') }}" alt="EcoTrace" width="180" height="60" class="h-10 w-auto object-contain">
                    </a>
                    <p class="text-xs sm:text-sm text-emerald-100/75 leading-relaxed max-w-sm">
                        Certified e-waste collection and chain-of-custody recycling platform for households and enterprises across India.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-900/60 border border-emerald-800/80 text-[11px] font-semibold text-lime-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-lime-400" aria-hidden="true"></span>
                        CPCB &amp; E-Waste Rules Compliant
                    </div>
                </div>

                {{-- Col 2: Main Website (opens in new tab) --}}
                <div class="lg:col-span-3 footer-reveal" data-footer-col style="--reveal-delay: 80ms;">
                    <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-white mb-4">Main Website</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100/75">
                        <li>
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-1.5 hover:text-lime-300 transition-colors">
                                <span>Home</span>
                                <svg class="w-3 h-3 opacity-60 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                        </li>
                        <li><a href="{{ route('about') }}" target="_blank" rel="noopener noreferrer" class="hover:text-lime-300 transition-colors">About Us</a></li>
                        <li><a href="{{ route('services') }}" target="_blank" rel="noopener noreferrer" class="hover:text-lime-300 transition-colors">Services</a></li>
                        <li><a href="{{ route('how-it-works') }}" target="_blank" rel="noopener noreferrer" class="hover:text-lime-300 transition-colors">How It Works</a></li>
                        <li><a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer" class="hover:text-lime-300 transition-colors">Blog &amp; Guides</a></li>
                    </ul>
                </div>

                {{-- Col 3: Customer Portal --}}
                <div class="lg:col-span-2 footer-reveal" data-footer-col style="--reveal-delay: 160ms;">
                    <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-white mb-4">Your Account</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100/75">
                        <li><a href="{{ route('customer.dashboard') }}" class="hover:text-lime-300 transition-colors">Overview</a></li>
                        <li><a href="{{ route('customer.requests.index') }}" class="hover:text-lime-300 transition-colors">My Orders</a></li>
                        <li><a href="{{ route('customer.requests.create') }}" class="hover:text-lime-300 transition-colors">Request Pickup</a></li>
                        <li><a href="{{ route('customer.history') }}" class="hover:text-lime-300 transition-colors">Certificates</a></li>
                        <li><a href="{{ route('customer.profile') }}" class="hover:text-lime-300 transition-colors">Profile &amp; Address</a></li>
                    </ul>
                </div>

                {{-- Col 4: Support & Contact --}}
                <div class="lg:col-span-3 footer-reveal" data-footer-col style="--reveal-delay: 240ms;">
                    <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-white mb-4">Support</h3>
                    <ul class="space-y-3 text-xs sm:text-sm text-emerald-100/75">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-lime-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>BKC Environmental Hub, Bandra East, Mumbai 400051</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-lime-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <a href="mailto:support@ecotrace.test" class="hover:text-lime-300 transition-colors break-all">support@ecotrace.test</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-lime-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <a href="tel:+9118002334567" class="hover:text-lime-300 transition-colors tabular-nums">+91 1800 233 4567</a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Bottom Sub-Footer --}}
            <div class="mt-10 pt-6 border-t border-emerald-900/70 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-emerald-200/70">
                <p>&copy; {{ date('Y') }} EcoTrace. All rights reserved.</p>
                <div class="flex flex-wrap items-center justify-center gap-6">
                    <a href="{{ route('faq') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Help &amp; FAQ</a>
                    <a href="{{ route('privacy') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Terms of Service</a>
                    <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Contact</a>
                </div>
            </div>
        </div>
    </footer>
</div>
@endsection
