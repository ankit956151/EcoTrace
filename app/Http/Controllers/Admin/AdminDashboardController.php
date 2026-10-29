<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\PartnerProfile;
use App\Models\PickupRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_partners' => PartnerProfile::count(),
            'pending_partners' => PartnerProfile::where('verification_status', 'pending')->count(),
            'total_requests' => PickupRequest::count(),
            'pending_requests' => PickupRequest::whereIn('current_status', ['submitted', 'under_review'])->count(),
            'assigned_requests' => PickupRequest::where('current_status', 'assigned')->count(),
            'completed_requests' => PickupRequest::where('current_status', 'completed')->count(),
        ];

        $recentRequests = PickupRequest::with(['user', 'items.category', 'activeAssignment.partner'])
            ->latest()
            ->take(6)
            ->get();

        $pendingPartners = PartnerProfile::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'pendingPartners'));
    }
}
