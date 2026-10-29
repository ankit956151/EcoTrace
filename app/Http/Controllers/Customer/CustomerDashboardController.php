<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\EwasteCategory;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\RequestStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $stats = [
            'total_requests' => PickupRequest::where('user_id', $user->id)->count(),
            'active_requests' => PickupRequest::where('user_id', $user->id)
                ->whereNotIn('current_status', ['completed', 'cancelled', 'rejected'])
                ->count(),
            'completed_requests' => PickupRequest::where('user_id', $user->id)
                ->where('current_status', 'completed')
                ->count(),
        ];

        $myRequests = PickupRequest::with(['items.category', 'activeAssignment.partner'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $categories = EwasteCategory::where('is_active', true)->get();

        return view('customer.dashboard', compact('stats', 'myRequests', 'categories'));
    }

    public function storeRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pickup_address' => ['required', 'string', 'max:255'],
            'pickup_city' => ['required', 'string', 'max:100'],
            'pickup_postal_code' => ['required', 'string', 'max:20'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time_slot' => ['required', 'string'],
            'special_instructions' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.category_id' => ['required', 'exists:ewaste_categories,id'],
            'items.*.item_name' => ['required', 'string', 'max:150'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'items.*.condition' => ['required', 'string', 'in:working,repairable,scrap,hazardous'],
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($validated, $user) {
            $referenceNo = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            $pickupRequest = PickupRequest::create([
                'reference_no' => $referenceNo,
                'user_id' => $user->id,
                'pickup_address' => $validated['pickup_address'],
                'pickup_city' => $validated['pickup_city'],
                'pickup_postal_code' => $validated['pickup_postal_code'],
                'preferred_date' => $validated['preferred_date'],
                'preferred_time_slot' => $validated['preferred_time_slot'],
                'special_instructions' => $validated['special_instructions'] ?? null,
                'current_status' => 'submitted',
            ]);

            foreach ($validated['items'] as $itemData) {
                PickupRequestItem::create([
                    'pickup_request_id' => $pickupRequest->id,
                    'category_id' => $itemData['category_id'],
                    'item_name' => $itemData['item_name'],
                    'quantity' => $itemData['quantity'],
                    'condition' => $itemData['condition'],
                ]);
            }

            RequestStatusHistory::create([
                'pickup_request_id' => $pickupRequest->id,
                'from_status' => null,
                'to_status' => 'submitted',
                'actor_id' => $user->id,
                'reason' => 'Request created by customer',
            ]);
        });

        return redirect()->route('customer.dashboard')->with('success', 'E-waste pickup request created successfully!');
    }
}
