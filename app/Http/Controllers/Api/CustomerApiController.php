<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StorePickupRequestRequest;
use App\Http\Requests\Api\UpdateCustomerProfileRequest;
use App\Http\Resources\EwasteCategoryResource;
use App\Http\Resources\PickupRequestResource;
use App\Http\Resources\UserResource;
use App\Models\AuditLog;
use App\Models\EwasteCategory;
use App\Models\PickupRequest;
use App\Models\RequestStatusHistory;
use App\Services\Requests\CreatePickupRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;

class CustomerApiController extends BaseApiController
{
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();

        $statusCounts = PickupRequest::where('user_id', $user->id)
            ->selectRaw('current_status, COUNT(*) as aggregate')
            ->groupBy('current_status')
            ->pluck('aggregate', 'current_status');

        $countFor = static fn (array $statuses): int => collect($statuses)
            ->sum(static fn (string $status): int => (int) ($statusCounts[$status] ?? 0));

        $totalRequests = (int) $statusCounts->sum();
        $pendingRequests = $countFor(['submitted', 'under_review']);
        $scheduledRequests = $countFor(['assigned', 'scheduled', 'in_transit']);
        $processingRequests = $countFor(['collected', 'received', 'processing']);
        $completedRequests = $countFor(['completed']);
        $cancelledRequests = $countFor(['cancelled', 'rejected']);
        $activeRequests = max(0, $totalRequests - $completedRequests - $cancelledRequests);

        $itemTotals = DB::table('pickup_request_items')
            ->join('pickup_requests', 'pickup_requests.id', '=', 'pickup_request_items.pickup_request_id')
            ->where('pickup_requests.user_id', $user->id)
            ->whereNotIn('pickup_requests.current_status', ['cancelled', 'rejected'])
            ->selectRaw('COALESCE(SUM(pickup_request_items.quantity), 0) as total_items, COALESCE(SUM(pickup_request_items.estimated_weight_kg), 0) as total_weight_kg')
            ->first();

        $stats = [
            'total_requests' => $totalRequests,
            'pending_requests' => $pendingRequests,
            'active_requests' => $activeRequests,
            'scheduled_requests' => $scheduledRequests,
            'processing_requests' => $processingRequests,
            'completed_requests' => $completedRequests,
            'cancelled_requests' => $cancelledRequests,
            'total_items' => (int) ($itemTotals->total_items ?? 0),
            'total_weight_kg' => round((float) ($itemTotals->total_weight_kg ?? 0), 1),
            'flow_stages' => [
                'submitted_review' => $pendingRequests,
                'assigned_scheduled' => $countFor(['assigned', 'scheduled']),
                'in_transit' => $countFor(['in_transit']),
                'collected_processing' => $processingRequests,
                'completed' => $completedRequests,
            ],
        ];

        $recent = PickupRequest::with(['items.category', 'activeAssignment.partner'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return $this->ok([
            'stats' => $stats,
            'requests' => PickupRequestResource::collection($recent),
            'categories' => EwasteCategoryResource::collection(
                EwasteCategory::where('is_active', true)->get()
            ),
        ]);
    }

    public function requestsIndex(Request $request): JsonResponse
    {
        $query = PickupRequest::with(['items.category', 'activeAssignment.partner'])
            ->where('user_id', $request->user()->id);

        if ($request->filled('status')) {
            $status = $request->string('status')->toString();
            $allowed = ['submitted', 'under_review', 'assigned', 'scheduled', 'in_transit', 'collected', 'received', 'completed', 'cancelled', 'rejected'];
            if (! in_array($status, $allowed, true)) {
                return $this->fail('Invalid status filter.', 422);
            }
            $query->where('current_status', $status);
        }

        $paginated = $query->latest()->paginate(10)->withQueryString();

        return $this->paginated($paginated, PickupRequestResource::collection($paginated->getCollection()));
    }

    public function requestsStore(StorePickupRequestRequest $request, CreatePickupRequest $createPickupRequest): JsonResponse
    {
        $pickupRequest = $createPickupRequest->handle($request->user(), $request->validated(), 'api');

        return $this->created(new PickupRequestResource($pickupRequest), 'Pickup request created successfully.');
    }

    public function requestsShow(Request $request, string $uuid): JsonResponse
    {
        $pickupRequest = $this->scopedRequest($request, $uuid)
            ->with([
                'items.category',
                'activeAssignment.partner.user',
                'assignments.partner',
                'events.actor',
                'statusHistories.actor',
                'processingOutcomes',
            ])
            ->first();

        if (! $pickupRequest) {
            return $this->fail('Request not found or unauthorized access.', 404);
        }

        return $this->ok(new PickupRequestResource($pickupRequest));
    }

    public function requestsTrack(Request $request, string $uuid): JsonResponse
    {
        $pickupRequest = $this->scopedRequest($request, $uuid)
            ->with(['items.category', 'events.actor', 'statusHistories.actor', 'activeAssignment.partner'])
            ->first();

        if (! $pickupRequest) {
            return $this->fail('Request not found or unauthorized access.', 404);
        }

        return $this->ok(new PickupRequestResource($pickupRequest));
    }

    public function requestsCancel(Request $request, string $uuid): JsonResponse
    {
        $pickupRequest = $this->scopedRequest($request, $uuid)->first();

        if (! $pickupRequest) {
            return $this->fail('Request not found or unauthorized access.', 404);
        }

        if (! in_array($pickupRequest->current_status, ['submitted', 'under_review'], true)) {
            return $this->fail(
                "Cannot cancel request in '{$pickupRequest->current_status}' status. Only submitted or under_review requests can be cancelled.",
                422
            );
        }

        DB::transaction(function () use ($pickupRequest, $request) {
            $oldStatus = $pickupRequest->current_status;
            $pickupRequest->update(['current_status' => 'cancelled']);

            RequestStatusHistory::create([
                'pickup_request_id' => $pickupRequest->id,
                'from_status' => $oldStatus,
                'to_status' => 'cancelled',
                'actor_id' => $request->user()->id,
                'reason' => 'Cancelled via REST API',
                'created_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'api_cancel_pickup_request',
                'target_type' => 'PickupRequest',
                'target_id' => $pickupRequest->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => ['reference_no' => $pickupRequest->reference_no],
            ]);
        });

        return $this->ok(new PickupRequestResource($pickupRequest->fresh(['items.category'])), 'Pickup request has been cancelled.');
    }

    public function history(Request $request): JsonResponse
    {
        $paginated = PickupRequest::with(['items.category', 'activeAssignment.partner'])
            ->where('user_id', $request->user()->id)
            ->where('current_status', 'completed')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return $this->paginated($paginated, PickupRequestResource::collection($paginated->getCollection()));
    }

    public function certificate(Request $request, string $uuid): JsonResponse
    {
        $pickupRequest = $this->scopedRequest($request, $uuid)
            ->where('current_status', 'completed')
            ->with(['user', 'items.category', 'activeAssignment.partner', 'processingOutcomes'])
            ->first();

        if (! $pickupRequest) {
            return $this->fail('Certificate not available for this request.', 404);
        }

        return $this->ok(new PickupRequestResource($pickupRequest));
    }

    public function notifications(Request $request): JsonResponse
    {
        if (! Schema::hasTable('notifications')) {
            return $this->ok([], null, 200, ['unread_count' => 0, 'pagination' => ['total' => 0, 'current_page' => 1, 'last_page' => 1]]);
        }

        $paginated = $request->user()->notifications()->latest()->paginate(20);

        $items = $paginated->getCollection()->map(fn ($notification) => [
            'id' => $notification->id,
            'type' => class_basename($notification->type),
            'data' => $notification->data,
            'read_at' => $notification->read_at?->toIso8601String(),
            'created_at' => $notification->created_at?->toIso8601String(),
        ]);

        return $this->ok($items, null, 200, [
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'pagination' => [
                'total' => $paginated->total(),
                'per_page' => $paginated->perPage(),
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'from' => $paginated->firstItem(),
                'to' => $paginated->lastItem(),
            ],
        ]);
    }

    public function markNotificationRead(Request $request, string $id): JsonResponse
    {
        if (! Schema::hasTable('notifications')) {
            return $this->fail('Notifications are not available.', 404);
        }

        $notification = $request->user()->notifications()->whereKey($id)->first();

        if (! $notification) {
            return $this->fail('Notification not found.', 404);
        }

        $notification->markAsRead();

        return $this->ok(null, 'Notification marked as read.');
    }

    public function profile(Request $request): JsonResponse
    {
        return $this->ok(new UserResource($request->user()->load('partnerProfile')));
    }

    public function profileUpdate(UpdateCustomerProfileRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return $this->ok(new UserResource($request->user()->fresh()), 'Profile updated successfully.');
    }

    public function passwordUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'api_token' => null,
            'api_token_expires_at' => null,
        ])->save();

        // Invalidate other sessions so a stolen session dies on password rotation (current device stays signed in).
        try {
            if (config('session.driver') === 'database') {
                $query = \Illuminate\Support\Facades\DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id);
                if ($request->hasSession() && $request->session()->getId()) {
                    $query->where('id', '!=', $request->session()->getId());
                }
                $query->delete();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Could not purge user sessions after password change', ['user_id' => $user->id]);
        }

        return $this->ok(null, 'Password updated successfully. Other devices have been signed out.');
    }

    protected function scopedRequest(Request $request, string $uuid)
    {
        return PickupRequest::where('user_id', $request->user()->id)->where('uuid', $uuid);
    }
}
