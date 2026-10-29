@extends('layouts.base')

@section('title', 'Sign In')

@section('body')
<div class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-slate-100">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <span class="inline-flex items-center justify-center p-3 bg-emerald-600 rounded-xl text-white shadow-lg shadow-emerald-700/30">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
        </span>
        <h2 class="mt-4 text-2xl font-extrabold text-slate-900 tracking-tight">EcoTrace Portal</h2>
        <p class="mt-1 text-sm text-slate-600">E-Waste Management & Traceability System</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow-xl sm:rounded-2xl sm:px-10 border border-slate-200/80">
            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs font-medium text-rose-800">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="space-y-5" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Email Address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-slate-300 rounded">
                        <label for="remember" class="ml-2 block text-xs text-slate-700">Remember me</label>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                        Sign In to Dashboard
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-4 text-center">
                <p class="text-xs text-slate-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-500">Register new account</a>
                </p>
            </div>

            <!-- Demo Credentials Helper -->
            <div class="mt-6 bg-slate-50 p-3 rounded-lg border border-slate-200 text-xs text-slate-600">
                <p class="font-bold text-slate-700 mb-1">Demo Accounts (Password: <code class="bg-slate-200 px-1 rounded text-slate-800">password</code>):</p>
                <div class="space-y-0.5">
                    <div><span class="font-semibold text-emerald-700">Admin:</span> admin@ecotrace.test</div>
                    <div><span class="font-semibold text-emerald-700">Partner/Seller:</span> partner@ecotrace.test</div>
                    <div><span class="font-semibold text-emerald-700">Customer:</span> customer@ecotrace.test</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
