<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AuditLog;
use App\Models\ChatbotLead;
use App\Models\EwasteCategory;
use App\Models\PartnerDocument;
use App\Models\PartnerProfile;
use App\Models\PickupEvent;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\ProcessingOutcome;
use App\Models\RequestStatusHistory;
use App\Models\User;
use App\Notifications\CollectionCompletedNotification;
use App\Notifications\PartnerAssignedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::where('role', 'customer')->count(),
            'total_partners' => PartnerProfile::count(),
            'pending_partners' => PartnerProfile::where('verification_status', 'pending')->count(),
            'total_requests' => PickupRequest::count(),
            'pending_requests' => PickupRequest::whereIn('current_status', ['submitted', 'under_review'])->count(),
            'assigned_requests' => PickupRequest::whereIn('current_status', ['assigned', 'scheduled', 'in_transit'])->count(),
            'completed_requests' => PickupRequest::where('current_status', 'completed')->count(),
            'collected_weight_kg' => (float) PickupEvent::whereNotNull('actual_weight_kg')->sum('actual_weight_kg'),
        ];

        $monthlyRequests = collect(range(5, 0))->map(function (int $monthsAgo) {
            $month = now()->subMonths($monthsAgo);

            return [
                'label' => $month->format('M'),
                'count' => PickupRequest::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        });

        $recentRequests = PickupRequest::with(['user', 'items.category', 'activeAssignment.partner'])
            ->latest()
            ->take(6)
            ->get();

        $pendingPartners = PartnerProfile::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'pendingPartners', 'monthlyRequests'));
    }

    public function customersIndex(Request $request): View
    {
        $query = User::where('role', 'customer')->withCount('pickupRequests');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(8)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function customersShow(string|int $id): View
    {
        $customer = User::where('role', 'customer')
            ->with(['pickupRequests.items.category'])
            ->whereIdentifier($id)
            ->firstOrFail();

        return view('admin.customers.show', compact('customer'));
    }

    public function partnersIndex(Request $request): View
    {
        $query = PartnerProfile::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        $partners = $query->latest()->paginate(8)->withQueryString();

        return view('admin.partners.index', compact('partners'));
    }

    public function partnersShow(string|int $id): View
    {
        $partner = PartnerProfile::with(['user', 'assignments.pickupRequest', 'documents'])
            ->whereIdentifier($id)
            ->firstOrFail();

        return view('admin.partners.show', compact('partner'));
    }

    public function verificationsIndex(): View
    {
        $pendingPartners = PartnerProfile::with(['user', 'documents'])
            ->where('verification_status', 'pending')
            ->latest()
            ->paginate(8);

        return view('admin.verifications.index', compact('pendingPartners'));
    }

    public function verificationsVerify(string|int $id): RedirectResponse
    {
        $partner = PartnerProfile::whereIdentifier($id)->firstOrFail();

        DB::transaction(function () use ($partner) {
            $partner->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
                'verified_by' => Auth::id(),
            ]);

            PartnerDocument::where('partner_profile_id', $partner->id)
                ->where('verification_status', 'pending')
                ->update([
                    'verification_status' => 'approved',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'verify_partner',
                'target_type' => 'PartnerProfile',
                'target_id' => $partner->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => ['company_name' => $partner->company_name, 'uuid' => $partner->uuid],
            ]);
        });

        return back()->with('success', 'Partner ' . $partner->company_name . ' has been verified and accredited!');
    }

    public function verificationsReject(string|int $id): RedirectResponse
    {
        $partner = PartnerProfile::whereIdentifier($id)->firstOrFail();

        DB::transaction(function () use ($partner) {
            $partner->update([
                'verification_status' => 'rejected',
            ]);

            PartnerDocument::where('partner_profile_id', $partner->id)
                ->where('verification_status', 'pending')
                ->update([
                    'verification_status' => 'rejected',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'reject_partner',
                'target_type' => 'PartnerProfile',
                'target_id' => $partner->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => ['company_name' => $partner->company_name, 'uuid' => $partner->uuid],
            ]);
        });

        return back()->with('success', 'Partner verification application has been rejected.');
    }

    public function documentsDownload(string|int $id): StreamedResponse
    {
        $document = PartnerDocument::whereIdentifier($id)->firstOrFail();

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found on disk.');
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'download_partner_document',
            'target_type' => 'PartnerDocument',
            'target_id' => $document->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => ['document_uuid' => $document->uuid, 'document_type' => $document->document_type],
        ]);

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_filename ?: basename($document->file_path)
        );
    }

    public function requestsIndex(Request $request): View
    {
        $query = PickupRequest::with(['user', 'items.category', 'activeAssignment.partner']);

        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                  ->orWhere('pickup_city', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(8)->withQueryString();

        return view('admin.requests.index', compact('requests'));
    }

    public function requestsShow(string|int $id): View
    {
        $request = PickupRequest::with(['user', 'items.category', 'activeAssignment.partner.user', 'statusHistories'])
            ->whereIdentifier($id)
            ->firstOrFail();

        $verifiedPartners = PartnerProfile::where('verification_status', 'verified')->get();

        return view('admin.requests.show', compact('request', 'verifiedPartners'));
    }

    public function requestsApprove(string|int $id): RedirectResponse
    {
        $pickupRequest = PickupRequest::whereIdentifier($id)->firstOrFail();

        if ($pickupRequest->current_status !== 'submitted') {
            return back()->with('error', 'Only submitted requests can be approved for review.');
        }

        $oldStatus = $pickupRequest->current_status;
        $pickupRequest->update(['current_status' => 'under_review']);

        RequestStatusHistory::create([
            'pickup_request_id' => $pickupRequest->id,
            'from_status' => $oldStatus,
            'to_status' => 'under_review',
            'actor_id' => Auth::id(),
            'reason' => 'Admin approved request for operational review',
        ]);

        return back()->with('success', 'Request moved to Under Review status.');
    }

    public function requestsReject(Request $request, string|int $id): RedirectResponse
    {
        $pickupRequest = PickupRequest::whereIdentifier($id)->firstOrFail();

        if (! in_array($pickupRequest->current_status, ['submitted', 'under_review'], true)) {
            return back()->with('error', 'Only submitted or under-review requests can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $pickupRequest->current_status;
        $pickupRequest->update(['current_status' => 'rejected']);

        RequestStatusHistory::create([
            'pickup_request_id' => $pickupRequest->id,
            'from_status' => $oldStatus,
            'to_status' => 'rejected',
            'actor_id' => Auth::id(),
            'reason' => $validated['rejection_reason'] ?? 'Rejected by administrator',
        ]);

        return back()->with('success', 'Request has been rejected.');
    }

    public function requestsAssign(Request $request, string|int $id): RedirectResponse
    {
        $pickupRequest = PickupRequest::whereIdentifier($id)->firstOrFail();

        if (! in_array($pickupRequest->current_status, ['submitted', 'under_review', 'assigned'], true)) {
            return back()->with('error', 'This request cannot be dispatched in its current status.');
        }

        $validated = $request->validate([
            'partner_id' => ['required', 'uuid'],
        ]);

        $partner = PartnerProfile::with('user')->whereIdentifier($validated['partner_id'])->firstOrFail();

        if ($partner->verification_status !== 'verified') {
            return back()->with('error', 'Cannot assign job to an unverified partner.');
        }

        DB::transaction(function () use ($pickupRequest, $partner) {
            // Cancel any pending assignment offer
            Assignment::where('pickup_request_id', $pickupRequest->id)
                ->where('status', 'offered')
                ->update(['status' => 'withdrawn']);

            // Create new assignment offer
            $assignment = Assignment::create([
                'pickup_request_id' => $pickupRequest->id,
                'partner_id' => $partner->id,
                'assigned_by' => Auth::id(),
                'status' => 'offered',
                'offered_at' => now(),
            ]);

            $oldStatus = $pickupRequest->current_status;
            $pickupRequest->update(['current_status' => 'assigned']);

            RequestStatusHistory::create([
                'pickup_request_id' => $pickupRequest->id,
                'from_status' => $oldStatus,
                'to_status' => 'assigned',
                'actor_id' => Auth::id(),
                'reason' => 'Admin dispatched request to ' . $partner->company_name,
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'assign_partner',
                'target_type' => 'PickupRequest',
                'target_id' => $pickupRequest->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => [
                    'partner_id' => $partner->id,
                    'reference_no' => $pickupRequest->reference_no,
                ],
            ]);

            // Notify partner
            try {
                $partner->user?->notify(new PartnerAssignedNotification($pickupRequest));
            } catch (\Throwable $e) {
                // Non-blocking notification
            }
        });

        return back()->with('success', 'Pickup request dispatched to ' . $partner->company_name . ' successfully!');
    }

    public function assignmentsIndex(): View
    {
        $assignments = Assignment::with(['pickupRequest.user', 'partner.user'])
            ->latest()
            ->paginate(8);

        return view('admin.assignments.index', compact('assignments'));
    }

    public function trackingIndex(): View
    {
        $events = PickupEvent::with(['pickupRequest.user', 'actor'])
            ->latest()
            ->take(20)
            ->get();

        $activeAssignments = Assignment::with(['pickupRequest.user', 'partner'])
            ->whereIn('status', ['accepted', 'in_transit', 'collected'])
            ->latest()
            ->get();

        return view('admin.tracking.index', compact('events', 'activeAssignments'));
    }

    public function outcomesIndex(): View
    {
        $outcomes = ProcessingOutcome::with(['pickupRequest.user', 'partner'])
            ->latest()
            ->paginate(8);

        $completedRequestsWithoutOutcome = PickupRequest::with(['activeAssignment.partner', 'items'])
            ->where('current_status', 'completed')
            ->whereDoesntHave('processingOutcomes')
            ->latest()
            ->get();

        return view('admin.outcomes.index', compact('outcomes', 'completedRequestsWithoutOutcome'));
    }

    public function outcomesStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pickup_request_id' => ['required', 'exists:pickup_requests,id'],
            'outcome_type' => ['required', 'string', 'in:refurbished_reused,recycled_materials,safe_disposal,scrap'],
            'quantity' => ['required', 'integer', 'min:1'],
            'recovered_materials_summary' => ['nullable', 'string', 'max:255'],
            'details' => ['required', 'string', 'max:1000'],
        ]);

        $pickupRequest = PickupRequest::with(['activeAssignment.partner', 'user'])->findOrFail($validated['pickup_request_id']);
        $partnerId = $pickupRequest->activeAssignment?->partner_id;

        if (! $partnerId) {
            return back()->with('error', 'This request has no assigned partner. Assign a partner before recording the processing outcome.');
        }

        $certificateRef = 'CERT-' . date('Y') . '-' . strtoupper(substr($pickupRequest->reference_no, -6));

        DB::transaction(function () use ($validated, $pickupRequest, $partnerId, $certificateRef) {
            ProcessingOutcome::create([
                'pickup_request_id' => $pickupRequest->id,
                'partner_id' => $partnerId,
                'outcome_type' => $validated['outcome_type'],
                'quantity' => $validated['quantity'],
                'recovered_materials_summary' => $validated['recovered_materials_summary'] ?? 'Metals, plastics, and circuit components recovered.',
                'details' => $validated['details'],
                'certificate_reference' => $certificateRef,
                'recorded_by' => Auth::id(),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'record_recycling_outcome',
                'target_type' => 'ProcessingOutcome',
                'target_id' => $pickupRequest->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => ['certificate_reference' => $certificateRef],
            ]);

            // Notify customer of completion certificate availability
            try {
                $pickupRequest->user?->notify(new CollectionCompletedNotification($pickupRequest));
            } catch (\Throwable $e) {
                // Non-blocking
            }
        });

        return back()->with('success', "Recycling outcome verified and Green Certificate {$certificateRef} issued!");
    }

    public function reportsIndex(Request $request): View
    {
        $metrics = [
            'total_requests' => PickupRequest::count(),
            'pending_requests' => PickupRequest::whereIn('current_status', ['submitted', 'under_review'])->count(),
            'scheduled_collections' => PickupRequest::whereIn('current_status', ['assigned', 'scheduled', 'in_transit'])->count(),
            'completed_collections' => PickupRequest::where('current_status', 'completed')->count(),
            'cancelled_requests' => PickupRequest::where('current_status', 'cancelled')->count(),
            'total_weight_kg' => (float) PickupEvent::where('event_type', 'collected')->sum('actual_weight_kg'),
            'items_collected_count' => PickupRequestItem::count(),
        ];

        // Real Category Distribution
        $categoriesBreakdown = EwasteCategory::withCount('items')->get();

        return view('admin.reports.index', compact('metrics', 'categoriesBreakdown'));
    }

    public function reportsExportCsv(): StreamedResponse
    {
        $fileName = 'ecotrace_ewaste_report_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');

            // Header row
            fputcsv($handle, [
                'Reference No',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'Pickup City',
                'Postal Code',
                'Preferred Date',
                'Time Slot',
                'Items Count',
                'Current Status',
                'Created At',
            ]);

            PickupRequest::with(['user', 'items'])
                ->chunk(100, function ($requests) use ($handle) {
                    foreach ($requests as $req) {
                        fputcsv($handle, array_map([$this, 'csvSafe'], [
                            $req->reference_no,
                            $req->user->name ?? 'N/A',
                            $req->user->email ?? 'N/A',
                            $req->user->phone ?? 'N/A',
                            $req->pickup_city,
                            $req->pickup_postal_code,
                            $req->preferred_date ? $req->preferred_date->format('Y-m-d') : '',
                            $req->preferred_time_slot,
                            $req->items->count(),
                            $req->current_status,
                            $req->created_at->toDateTimeString(),
                        ]));
                    }
                });

            fclose($handle);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function notificationsIndex(): View
    {
        $recentLogs = AuditLog::with('user')->latest()->take(20)->get();
        return view('admin.notifications.index', compact('recentLogs'));
    }

    public function settingsIndex(): View
    {
        $categories = EwasteCategory::all();
        return view('admin.settings.index', compact('categories'));
    }

    public function profile(): View
    {
        return view('admin.profile');
    }

    public function profileUpdate(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'regex:/^(?:\+91[\s\-]?)?[0-9]{5}[\s\-]?[0-9]{5}$/'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Administrator profile updated successfully!');
    }

    public function leadsIndex(Request $request): View
    {
        $query = ChatbotLead::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('device_type', 'like', "%{$search}%")
                    ->orWhere('device_model', 'like', "%{$search}%");
            });
        }

        $leads = $query->latest()->paginate(12)->withQueryString();

        $summary = [
            'total' => ChatbotLead::count(),
            'new' => ChatbotLead::where('status', 'new')->count(),
            'contacted' => ChatbotLead::where('status', 'contacted')->count(),
            'converted' => ChatbotLead::where('status', 'converted')->count(),
        ];

        return view('admin.leads.index', compact('leads', 'summary'));
    }

    public function leadsUpdateStatus(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:new,contacted,converted,closed'],
        ]);

        $lead = ChatbotLead::where('uuid', $id)->firstOrFail();
        $lead->update(['status' => $validated['status']]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'chatbot_lead_status_updated',
            'target_type' => 'ChatbotLead',
            'target_id' => $lead->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['uuid' => $lead->uuid, 'status' => $validated['status']],
        ]);

        return back()->with('success', 'Lead status updated.');
    }

    private function csvSafe(mixed $value): string
    {
        $cell = (string) $value;
        if ($cell !== '' && in_array($cell[0], ['=', '+', '-', '@'], true)) {
            $cell = "'" . $cell;
        }
        return $cell;
    }
}
