<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StorePartnerDocumentRequest;
use App\Http\Requests\Api\UpdateAssignmentStatusRequest;
use App\Http\Requests\Api\UpdatePartnerDocumentRequest;
use App\Http\Resources\AssignmentResource;
use App\Http\Resources\PartnerDocumentResource;
use App\Http\Resources\PartnerProfileResource;
use App\Http\Resources\UserResource;
use App\Models\Assignment;
use App\Models\AuditLog;
use App\Models\PartnerDocument;
use App\Models\PartnerProfile;
use App\Services\Assignment\UpdateAssignmentStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SellerApiController extends BaseApiController
{
    public function dashboard(Request $request): JsonResponse
    {
        $partner = $this->partnerProfile($request);

        $baseQuery = Assignment::where('partner_id', $partner->id);

        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $pendingOffers = (int) ($statusCounts['offered'] ?? 0);
        $acceptedCount = (int) ($statusCounts['accepted'] ?? 0);
        $inTransitCount = (int) ($statusCounts['in_transit'] ?? 0);
        $collectedCount = (int) ($statusCounts['collected'] ?? 0);
        $receivedCount = (int) ($statusCounts['received'] ?? 0);
        $completedPickups = (int) ($statusCounts['completed'] ?? 0);
        $declinedCount = (int) ($statusCounts['declined'] ?? 0);
        $activePickups = $acceptedCount + $inTransitCount + $collectedCount;
        $totalAssignments = (int) $statusCounts->sum();

        $docsApproved = PartnerDocument::where('partner_profile_id', $partner->id)
            ->where('verification_status', 'approved')->count();
        $docsPending = PartnerDocument::where('partner_profile_id', $partner->id)
            ->where('verification_status', 'pending')->count();
        $docsRejected = PartnerDocument::where('partner_profile_id', $partner->id)
            ->where('verification_status', 'rejected')->count();

        $stats = [
            'pending_offers' => $pendingOffers,
            'active_pickups' => $activePickups,
            'completed_pickups' => $completedPickups,
            'verification_status' => $partner->verification_status,
            'documents_total' => $docsApproved + $docsPending + $docsRejected,
            'documents_pending' => $docsPending,
            'documents_approved' => $docsApproved,
            'documents_rejected' => $docsRejected,
        ];

        $assignments = Assignment::with(['pickupRequest.user', 'pickupRequest.items.category'])
            ->where('partner_id', $partner->id)
            ->latest()
            ->take(8)
            ->get();

        $allPartnerAssignments = Assignment::with(['pickupRequest.items', 'pickupRequest.events', 'pickupRequest.user'])
            ->where('partner_id', $partner->id)
            ->get();

        $totalWeightKg = 0.0;
        $totalItemsProcessed = 0;
        foreach ($allPartnerAssignments as $item) {
            $req = $item->pickupRequest;
            if (! $req) {
                continue;
            }
            $collectedEvent = $req->events->firstWhere('event_type', 'collected');
            if ($collectedEvent && $collectedEvent->actual_weight_kg) {
                $totalWeightKg += (float) $collectedEvent->actual_weight_kg;
            } elseif ($item->status === 'completed') {
                $totalWeightKg += (float) $req->items->sum('estimated_weight_kg');
            }
            if (in_array($item->status, ['collected', 'received', 'completed'], true)) {
                $totalItemsProcessed += (int) $req->items->sum('quantity');
            }
        }

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth();
            $monthEnd = (clone $monthStart)->endOfMonth();
            $inMonth = $allPartnerAssignments->filter(function ($a) use ($monthStart, $monthEnd) {
                return $a->created_at && $a->created_at->between($monthStart, $monthEnd);
            });
            $monthlyTrend[] = [
                'label' => $monthStart->format('M'),
                'full_label' => $monthStart->format('M Y'),
                'assigned' => $inMonth->count(),
                'completed' => $inMonth->where('status', 'completed')->count(),
            ];
        }

        $recentCompleted = $allPartnerAssignments
            ->where('status', 'completed')
            ->sortByDesc('updated_at')
            ->take(5)
            ->map(function ($a) {
                $req = $a->pickupRequest;
                $collectedEvent = $req?->events?->firstWhere('event_type', 'collected');
                $weight = $collectedEvent?->actual_weight_kg
                    ?? ($req ? $req->items->sum('estimated_weight_kg') : 0);

                return [
                    'uuid' => $a->uuid,
                    'reference_no' => $req?->reference_no ?? 'REQ-N/A',
                    'customer_name' => $req?->user?->name ?? 'Customer',
                    'city' => $req?->pickup_city ?? '—',
                    'weight_kg' => round((float) $weight, 1),
                    'items_count' => $req ? (int) $req->items->sum('quantity') : 0,
                    'completed_at' => optional($a->updated_at)->toIso8601String(),
                ];
            })
            ->values();

        $completionRate = $totalAssignments > 0
            ? (int) round(($completedPickups / $totalAssignments) * 100)
            : 0;

        return $this->ok([
            'partner' => new PartnerProfileResource($partner),
            'stats' => $stats,
            'reports' => [
                'total_assignments' => $totalAssignments,
                'completion_rate' => $completionRate,
                'total_weight_kg' => round($totalWeightKg, 1),
                'total_items_processed' => $totalItemsProcessed,
                'status_breakdown' => [
                    'offered' => $pendingOffers,
                    'accepted' => $acceptedCount,
                    'in_transit' => $inTransitCount,
                    'collected' => $collectedCount + $receivedCount,
                    'completed' => $completedPickups,
                    'declined' => $declinedCount,
                ],
                'monthly_trend' => $monthlyTrend,
                'recent_completed' => $recentCompleted,
            ],
            'assignments' => AssignmentResource::collection($assignments),
        ]);
    }

    public function assignmentsIndex(Request $request): JsonResponse
    {
        $partner = $this->partnerProfile($request);

        $allowed = ['offered', 'accepted', 'declined', 'withdrawn', 'in_transit', 'collected', 'received', 'completed'];

        $query = Assignment::with(['pickupRequest.user', 'pickupRequest.items.category'])
            ->where('partner_id', $partner->id);

        if ($request->filled('status') && in_array($request->string('status')->toString(), $allowed, true)) {
            $query->where('status', $request->string('status')->toString());
        }

        $paginated = $query->latest()->paginate(10)->withQueryString();

        return $this->paginated($paginated, AssignmentResource::collection($paginated->getCollection()));
    }

    public function assignmentsShow(Request $request, string $uuid): JsonResponse
    {
        $assignment = $this->scopedAssignment($request, $uuid)
            ->with([
                'pickupRequest.user',
                'pickupRequest.items.category',
                'pickupRequest.events.actor',
                'pickupRequest.statusHistories.actor',
                'partner',
            ])
            ->first();

        if (! $assignment) {
            return $this->fail('Assignment not found or unauthorized access.', 404);
        }

        return $this->ok(new AssignmentResource($assignment));
    }

    public function updateStatus(UpdateAssignmentStatusRequest $request, string $uuid, UpdateAssignmentStatus $updateAssignmentStatus): JsonResponse
    {
        $partner = $this->partnerProfile($request);
        $assignment = Assignment::where('partner_id', $partner->id)->where('uuid', $uuid)->first();

        if (! $assignment) {
            return $this->fail('Assignment not found or unauthorized access.', 404);
        }

        $assignment = $updateAssignmentStatus->handle(
            $assignment,
            $request->user(),
            $partner,
            $request->validated(),
            $request->boolean('customer_acknowledged')
        );

        return $this->ok(new AssignmentResource($assignment), 'Assignment status updated to '.$assignment->status.'.');
    }

    public function schedule(Request $request): JsonResponse
    {
        $partner = $this->partnerProfile($request);

        $schedule = Assignment::with(['pickupRequest.user', 'pickupRequest.items'])
            ->where('partner_id', $partner->id)
            ->whereIn('status', ['accepted', 'in_transit'])
            ->join('pickup_requests', 'pickup_requests.id', '=', 'assignments.pickup_request_id')
            ->orderByRaw('pickup_requests.preferred_date IS NULL')
            ->orderBy('pickup_requests.preferred_date')
            ->select('assignments.*')
            ->limit(50)
            ->get();

        return $this->ok([
            'schedule' => AssignmentResource::collection($schedule),
            'count' => $schedule->count(),
            'partner' => new PartnerProfileResource($partner),
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $partner = $this->partnerProfile($request);

        $paginated = Assignment::with(['pickupRequest.user', 'pickupRequest.items'])
            ->where('partner_id', $partner->id)
            ->where('status', 'completed')
            ->orderByDesc('updated_at')
            ->paginate(10)
            ->withQueryString();

        return $this->paginated($paginated, AssignmentResource::collection($paginated->getCollection()));
    }

    public function documents(Request $request): JsonResponse
    {
        $partner = $this->partnerProfile($request);
        $documents = PartnerDocument::where('partner_profile_id', $partner->id)->latest()->get();

        $counts = [
            'total' => $documents->count(),
            'approved' => $documents->where('verification_status', 'approved')->count(),
            'pending' => $documents->where('verification_status', 'pending')->count(),
            'rejected' => $documents->where('verification_status', 'rejected')->count(),
        ];

        return $this->ok([
            'documents' => PartnerDocumentResource::collection($documents),
            'counts' => $counts,
        ]);
    }

    public function documentsStore(StorePartnerDocumentRequest $request): JsonResponse
    {
        $partner = $this->partnerProfile($request);
        $validated = $request->validated();
        $file = $request->file('document_file');
        $filePath = $file->store('partner_documents', 'local');

        $document = PartnerDocument::create([
            'partner_profile_id' => $partner->id,
            'document_type' => $validated['document_type'],
            'document_number' => $validated['document_number'],
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'expiry_date' => $validated['expires_at'],
            'verification_status' => 'pending',
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'upload_compliance_document',
            'target_type' => 'PartnerDocument',
            'target_id' => $document->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['document_type' => $validated['document_type'], 'uuid' => $document->uuid],
        ]);

        return $this->created(new PartnerDocumentResource($document), 'Document uploaded and queued for admin review.');
    }

    public function documentsView(Request $request, string $uuid): BinaryFileResponse
    {
        $partner = $this->partnerProfile($request);
        $document = PartnerDocument::where('partner_profile_id', $partner->id)->where('uuid', $uuid)->firstOrFail();
        $disk = Storage::disk('local');

        abort_unless($disk->exists($document->file_path), 404, 'Document file not found on disk.');

        $filename = preg_replace('/[^\w.\- ]+/', '', $document->original_filename ?: basename($document->file_path)) ?: 'document';

        // Serve inline only for image/pdf types, detected on-disk (never the
        // client-supplied type); anything else is forced to an attachment.
        $detectedMime = $disk->mimeType($document->file_path) ?: 'application/octet-stream';
        $inlineAllowed = in_array($detectedMime, ['application/pdf', 'image/png', 'image/jpeg'], true);

        return response()->file($disk->path($document->file_path), [
            'Content-Type' => $inlineAllowed ? $detectedMime : 'application/octet-stream',
            'Content-Disposition' => ($inlineAllowed ? 'inline' : 'attachment').'; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
        ]);
    }

    public function documentsDownload(Request $request, string $uuid): StreamedResponse
    {
        $partner = $this->partnerProfile($request);
        $document = PartnerDocument::where('partner_profile_id', $partner->id)->where('uuid', $uuid)->firstOrFail();

        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'Document file not found on disk.');

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_filename ?: basename($document->file_path)
        );
    }

    public function documentsUpdate(UpdatePartnerDocumentRequest $request, string $uuid): JsonResponse
    {
        $partner = $this->partnerProfile($request);
        $document = PartnerDocument::where('partner_profile_id', $partner->id)->where('uuid', $uuid)->first();

        if (! $document) {
            return $this->fail('Document not found.', 404);
        }

        if ($document->verification_status === 'approved') {
            return $this->fail('Approved documents cannot be replaced. Contact your regional compliance officer.', 422);
        }

        $validated = $request->validated();
        $file = $request->file('document_file');
        $newPath = $file->store('partner_documents', 'local');
        $oldPath = $document->file_path;

        $document->update([
            'document_number' => $validated['document_number'],
            'file_path' => $newPath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'expiry_date' => $validated['expires_at'],
            'verification_status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'replace_compliance_document',
            'target_type' => 'PartnerDocument',
            'target_id' => $document->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['document_type' => $document->document_type, 'uuid' => $document->uuid],
        ]);

        return $this->ok(new PartnerDocumentResource($document->fresh()), 'Document replaced and queued for re-verification.');
    }

    public function documentsDestroy(Request $request, string $uuid): JsonResponse
    {
        $partner = $this->partnerProfile($request);
        $document = PartnerDocument::where('partner_profile_id', $partner->id)->where('uuid', $uuid)->first();

        if (! $document) {
            return $this->fail('Document not found.', 404);
        }

        if ($document->verification_status === 'approved') {
            return $this->fail('Approved documents cannot be deleted.', 422);
        }

        Storage::disk('local')->delete($document->file_path);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_compliance_document',
            'target_type' => 'PartnerDocument',
            'target_id' => $document->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['document_type' => $document->document_type, 'uuid' => $document->uuid],
        ]);

        $document->delete();

        return $this->ok(null, 'Document removed from your compliance file.');
    }

    public function notifications(Request $request): JsonResponse
    {
        if (! Schema::hasTable('notifications')) {
            return $this->ok([], null, 200, ['unread_count' => 0]);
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
        return $this->ok([
            'user' => new UserResource($request->user()->load('partnerProfile')),
            'partner' => new PartnerProfileResource($this->partnerProfile($request)),
        ]);
    }

    public function profileUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(?:\+91[\s\-]?)?[0-9]{5}[\s\-]?[0-9]{5}$/'],
            'company_name' => ['required', 'string', 'min:2', 'max:255'],
            'registration_number' => ['nullable', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9\/\-\s.]{3,100}$/'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $partner = $this->partnerProfile($request);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        $partner->update([
            'company_name' => $validated['company_name'],
            'registration_number' => $validated['registration_number'] ?? null,
        ]);

        return $this->ok([
            'user' => new UserResource($user->fresh()->load('partnerProfile')),
            'partner' => new PartnerProfileResource($partner->fresh()),
        ], 'Partner profile updated successfully.');
    }

    protected function partnerProfile(Request $request): PartnerProfile
    {
        $user = $request->user();

        return $user->partnerProfile ?? PartnerProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $user->name.' Collections',
                'partner_type' => 'collector',
                'verification_status' => 'pending',
            ]
        );
    }

    protected function scopedAssignment(Request $request, string $uuid)
    {
        $partner = $this->partnerProfile($request);

        return Assignment::where('partner_id', $partner->id)->where('uuid', $uuid);
    }
}
