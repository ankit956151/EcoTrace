<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\PartnerProfile;
use App\Models\PickupEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $partnerProfile = $user->partnerProfile ?? PartnerProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $user->name . ' Collections',
                'partner_type' => 'collector',
                'verification_status' => 'pending',
            ]
        );

        $stats = [
            'pending_offers' => Assignment::where('partner_id', $partnerProfile->id)->where('status', 'offered')->count(),
            'active_pickups' => Assignment::where('partner_id', $partnerProfile->id)->where('status', 'accepted')->count(),
            'completed_pickups' => Assignment::where('partner_id', $partnerProfile->id)->where('status', 'completed')->count(),
            'verification_status' => $partnerProfile->verification_status,
        ];

        $assignedRequests = Assignment::with(['pickupRequest.user', 'pickupRequest.items.category'])
            ->where('partner_id', $partnerProfile->id)
            ->latest()
            ->take(8)
            ->get();

        return view('seller.dashboard', compact('partnerProfile', 'stats', 'assignedRequests'));
    }
}
