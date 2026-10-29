@extends('layouts.base')

@section('body')
<div class="min-h-full flex flex-col bg-slate-50">
    <!-- Customer Top Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Brand & Main links -->
                <div class="flex items-center">
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-3">
                        <span class="inline-flex items-center justify-center p-2 bg-emerald-600 rounded-lg text-white shadow-md shadow-emerald-700/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </span>
                        <div>
                            <span class="font-bold text-slate-900 text-base">EcoTrace</span>
                            <span class="text-xs text-emerald-600 block font-medium -mt-1">Customer Portal</span>
                        </div>
                    </a>
                    <nav class="hidden md:ml-8 md:flex md:space-x-4">
                        <a href="{{ route('customer.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('customer.dashboard') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            My Requests
                        </a>
                    </nav>
                </div>

                <!-- User profile & Logout -->
                <div class="flex items-center space-x-4">
                    <div class="hidden sm:block text-right">
                        <span class="text-xs text-slate-500 block">Generator Account</span>
                        <span class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-slate-300 shadow-sm text-xs font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 w-full">
        @if(session('success'))
            <div class="alert-box mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between">
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button type="button" data-dismiss="alert" class="text-emerald-600 hover:text-emerald-900">&times;</button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert-box mb-4 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between">
                <span class="text-sm font-medium">{{ session('error') }}</span>
                <button type="button" data-dismiss="alert" class="text-rose-600 hover:text-rose-900">&times;</button>
            </div>
        @endif
    </div>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-auto py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} EcoTrace E-Waste Management System — M.Sc. IT Final Year Capstone Project.
        </div>
    </footer>
</div>
@endsection
