@extends('layouts.customer')

@section('title', 'Customer Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header banner with CTA -->
    <div class="bg-gradient-to-r from-emerald-700 to-teal-800 rounded-2xl shadow-md p-6 text-white flex flex-col sm:flex-row items-center justify-between">
        <div>
            <h1 class="text-xl sm:text-2xl font-black">Responsible E-Waste Recycling</h1>
            <p class="text-emerald-100 text-xs sm:text-sm mt-1 max-w-xl">Dispose of obsolete electronics, mobile phones, computers, and batteries safely through authorized collection and certified recycling partners.</p>
        </div>
        <button onclick="document.getElementById('new-request-modal').classList.remove('hidden')" class="mt-4 sm:mt-0 px-5 py-2.5 bg-white text-emerald-800 font-bold rounded-xl shadow-lg hover:bg-emerald-50 transition transform hover:-translate-y-0.5 text-xs sm:text-sm">
            + Request New Pickup
        </button>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="card-stat">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pickups Requested</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_requests'] }}</p>
            <p class="text-xs text-slate-500 mt-2">All time submissions</p>
        </div>
        <div class="card-stat">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Active Pickups In Progress</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['active_requests'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Assigned or in transit</p>
        </div>
        <div class="card-stat">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Completed & Certified</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['completed_requests'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Certified safe recycling</p>
        </div>
    </div>

    <!-- My Requests History & Tracking -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">My E-Waste Collection History</h2>
            <span class="text-xs text-slate-500">Live Timeline</span>
        </div>

        @if($myRequests->isEmpty())
            <div class="text-center py-12 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <h3 class="mt-2 text-sm font-semibold text-slate-800">You haven't created any pickup requests yet</h3>
                <p class="mt-1 text-xs text-slate-500">Click the button below to schedule your first safe e-waste pickup.</p>
                <button onclick="document.getElementById('new-request-modal').classList.remove('hidden')" class="mt-4 px-4 py-2 bg-emerald-600 text-white font-semibold text-xs rounded-lg shadow hover:bg-emerald-700 transition">
                    Create E-Waste Pickup Request
                </button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-3">Reference No</th>
                            <th class="py-3 px-3">Items</th>
                            <th class="py-3 px-3">Pickup Location</th>
                            <th class="py-3 px-3">Date Slot</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Assigned Partner</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($myRequests as $req)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $req->reference_no }}</td>
                                <td class="py-3 px-3">
                                    @foreach($req->items as $it)
                                        <span class="inline-block bg-slate-100 rounded px-1.5 py-0.5 text-xs text-slate-700 mr-1">{{ $it->item_name }} ({{ $it->quantity }})</span>
                                    @endforeach
                                </td>
                                <td class="py-3 px-3">{{ $req->pickup_address }}, {{ $req->pickup_city }}</td>
                                <td class="py-3 px-3">{{ $req->preferred_date->format('d M Y') }} ({{ $req->preferred_time_slot }})</td>
                                <td class="py-3 px-3">
                                    <span class="badge-status bg-emerald-100 text-emerald-800">
                                        {{ ucfirst(str_replace('_', ' ', $req->current_status)) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-slate-500">
                                    {{ $req->activeAssignment?->partner?->company_name ?? 'Assignment in progress' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Modal: New Pickup Request -->
<div id="new-request-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Request E-Waste Pickup</h3>
            <button onclick="document.getElementById('new-request-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>

        <form action="{{ route('customer.requests.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf

            <!-- Item selection -->
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <p class="text-xs font-bold text-slate-700 uppercase tracking-wider">Device Item Details</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600">Category</label>
                        <select name="items[0][category_id]" required class="mt-1 block w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600">Item Name</label>
                        <input type="text" name="items[0][item_name]" placeholder="e.g. Dell Laptop / iPhone" required class="mt-1 block w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600">Quantity</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" max="100" required class="mt-1 block w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600">Physical Condition</label>
                        <select name="items[0][condition]" class="mt-1 block w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="scrap">Scrap / Non-working</option>
                            <option value="repairable">Partially working / Repairable</option>
                            <option value="working">Fully Functional</option>
                            <option value="hazardous">Damaged Battery / Swollen</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Address and Scheduling -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Pickup Address</label>
                <input type="text" name="pickup_address" value="{{ auth()->user()->address }}" required placeholder="Street address, building, flat number" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">City</label>
                    <input type="text" name="pickup_city" value="{{ auth()->user()->city ?? 'Mumbai' }}" required class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Postal / Pin Code</label>
                    <input type="text" name="pickup_postal_code" value="{{ auth()->user()->postal_code ?? '400001' }}" required class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Preferred Date</label>
                    <input type="date" name="preferred_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Preferred Time Window</label>
                    <select name="preferred_time_slot" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="09:00 - 12:00">Morning (09:00 - 12:00)</option>
                        <option value="12:00 - 15:00">Afternoon (12:00 - 15:00)</option>
                        <option value="15:00 - 18:00">Evening (15:00 - 18:00)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Special Instructions (Optional)</label>
                <textarea name="special_instructions" rows="2" placeholder="e.g. Gate security code, heavy desktop tower" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('new-request-modal').classList.add('hidden')" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow-md hover:bg-emerald-700 transition">
                    Submit Pickup Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
