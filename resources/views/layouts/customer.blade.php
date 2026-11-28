@extends('layouts.base')

@section('body')
@php
    $accountNav = [
        ['label' => 'Overview', 'route' => 'customer.dashboard', 'pattern' => 'customer.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'My Requests', 'route' => 'customer.requests.index', 'pattern' => 'customer.requests.*', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['label' => 'History & Certificates', 'route' => 'customer.history', 'pattern' => 'customer.history', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
        ['label' => 'Notifications', 'route' => 'customer.notifications', 'pattern' => 'customer.notifications', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
        ['label' => 'Profile & Address', 'route' => 'customer.profile', 'pattern' => 'customer.profile', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ];
@endphp

<div class="min-h-screen flex flex-col bg-[#F8FAF7]">
    <x-public-header />

    <!-- Account context strip: breadcrumb + signed-in identity (no h1 here) -->
    <div class="bg-white border-b border-eco-border">
        <div class="container-custom h-11 flex items-center justify-between gap-4 text-xs">
            <nav class="flex items-center gap-1.5 min-w-0 text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brand-700 transition-colors shrink-0">Home</a>
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="font-semibold text-slate-800 truncate">My Account</span>
                @hasSection('account-section')
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-brand-700 font-semibold truncate">@yield('account-section')</span>
                @endif
            </nav>
            <p class="hidden sm:flex items-center gap-1.5 text-slate-500 shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                <span class="max-w-[220px] truncate">{{ auth()->user()->name }}</span>
            </p>
        </div>
    </div>

    <main id="main-content" class="flex-1">
        <div class="container-custom py-5 sm:py-7">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="alert-box mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm text-sm font-medium" role="status">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" data-dismiss="alert" class="text-emerald-700 hover:text-emerald-900 text-xl leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-box mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm text-sm font-medium" role="alert">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" data-dismiss="alert" class="text-rose-700 hover:text-rose-900 text-xl leading-none min-w-[32px] min-h-[32px] flex items-center justify-center" aria-label="Dismiss">&times;</button>
                </div>
            @endif

            <!-- Mobile / Tablet: horizontally scrollable account nav pills -->
            <nav class="lg:hidden -mx-4 sm:-mx-6 px-4 sm:px-6 mb-5 overflow-x-auto" aria-label="Account navigation">
                <div class="flex items-center gap-2 w-max pb-1">
                    @foreach($accountNav as $item)
                        <a href="{{ route($item['route']) }}" @if(request()->routeIs($item['pattern'])) aria-current="page" @endif class="inline-flex items-center gap-1.5 px-4 min-h-[44px] rounded-full text-sm font-semibold whitespace-nowrap border transition-colors {{ request()->routeIs($item['pattern']) ? 'bg-brand-700 border-brand-700 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-700 hover:border-emerald-300 hover:text-brand-700' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-[290px_minmax(0,1fr)] gap-6 items-start">
                <!-- Desktop: sticky account sidebar -->
                <aside class="hidden lg:block lg:sticky lg:top-24 space-y-4" aria-label="Account sidebar">
                    <!-- Identity card -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                        <div class="flex items-center gap-3.5">
                            <span class="w-14 h-14 shrink-0 rounded-xl bg-emerald-100 text-brand-700 flex items-center justify-center font-bold text-lg border border-emerald-200" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                                <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                    Generator
                                </span>
                            </div>
                        </div>
                        <dl class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Member Since</dt>
                                <dd class="mt-0.5 font-semibold text-slate-800">{{ auth()->user()->created_at->format('M Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">City</dt>
                                <dd class="mt-0.5 font-semibold text-slate-800 truncate">{{ auth()->user()->city ?? 'Not provided' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Account navigation card -->
                    <nav class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-3" aria-label="Account navigation">
                        <p class="px-3 pt-2 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Manage Account</p>
                        <ul class="space-y-1">
                            @foreach($accountNav as $item)
                                @php $active = request()->routeIs($item['pattern']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif class="flex items-center gap-2.5 px-3 min-h-[44px] rounded-xl text-sm font-semibold transition-colors {{ $active ? 'bg-brand-700 text-white shadow-sm' : 'text-slate-600 hover:bg-emerald-50 hover:text-brand-700' }}">
                                        <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-emerald-100' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path></svg>
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-2 pt-2 border-t border-slate-100">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3 min-h-[44px] rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </nav>

                    <!-- Support card -->
                    <div class="rounded-2xl border border-emerald-900/10 bg-brand-950 text-emerald-100 p-5">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-400">Need Help?</p>
                        <p class="mt-1.5 text-sm font-semibold text-white leading-snug">Pickup or certificate issue? Our support team replies within one working day.</p>
                        <a href="mailto:support@ecotrace.test" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300 hover:text-white transition-colors break-all">
                            support@ecotrace.test
                        </a>
                    </div>
                </aside>

                <!-- Page content -->
                <div class="min-w-0">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    <x-public-footer />
</div>
@endsection
