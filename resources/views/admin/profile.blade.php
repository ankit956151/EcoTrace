@extends('layouts.admin')

@section('title', 'Admin Profile — EcoTrace Admin')
@section('page_title', 'System Administrator Profile & Security')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="System Administrator Profile"
        subtitle="Manage supervisory credentials, administrative contacts, and multi-factor security."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Profile' => null
        ]"
    />

    <!-- 2-Column Responsive Workspace Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Administrator Identity Card -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm space-y-5">
            <div class="text-center pb-5 border-b border-slate-100">
                <div class="w-20 h-20 mx-auto rounded-2xl bg-emerald-100 text-brand-700 flex items-center justify-center font-bold text-2xl border-2 border-emerald-200 shadow-sm mb-3">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <h3 class="text-base font-bold text-slate-900 tracking-tight">{{ auth()->user()->name }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ auth()->user()->email }}</p>
                <div class="mt-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-emerald-500"></span>
                        Super Administrator
                    </span>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">Security Clearance</span>
                    <span class="font-semibold text-slate-800">Tier-1 Root Operator (Full Read-Write)</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">System Role</span>
                    <span class="font-semibold text-slate-800">Admin Control Unit</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">Audit Log Status</span>
                    <span class="text-emerald-700 font-semibold flex items-center mt-0.5">
                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Continuous Immutable Logging
                    </span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">Active Since</span>
                    <span class="text-slate-600">{{ auth()->user()->created_at->format('M d, Y') }}</span>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('admin.settings.index') }}" class="btn-outline w-full text-xs py-2 flex items-center justify-center space-x-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                    <span>System Settings & Parameters</span>
                </a>
            </div>
        </div>

        <!-- Right: Contact Update & Security Card -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900">Administrator Contact & Credentials</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Maintain up-to-date administrator credentials for system notices and dispatch monitoring.</p>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-input
                            label="Administrator Name"
                            name="name"
                            :value="auth()->user()->name"
                            required
                        />

                        <x-input
                            label="System Email"
                            name="email"
                            type="email"
                            :value="auth()->user()->email"
                            required
                        />
                    </div>

                    <x-input
                        label="Emergency Operations Phone"
                        name="phone"
                        type="tel"
                        minlength="10"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        inputmode="numeric"
                        :value="auth()->user()->phone"
                        placeholder="9876543210"
                    />

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-primary text-xs font-bold py-2.5 px-6">
                            Save Administrator Info
                        </button>
                    </div>
                </form>
            </div>

            <!-- Administrative Security Badge -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 text-xs space-y-3">
                <h4 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Administrative Security Clearance</h4>
                <div class="p-4 bg-emerald-50/70 rounded-xl border border-emerald-200 text-brand-900 space-y-1">
                    <p class="font-bold text-xs">Superuser Operational Authorization Active</p>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Full read-write permissions across customer registries, partner verification workflows, regulatory reports, and database manifests.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
