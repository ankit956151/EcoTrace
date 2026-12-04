<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\EwasteCategoryResource;
use App\Models\BlogArticle;
use App\Models\EwasteCategory;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\HowItWorksStep;
use App\Models\PartnerProfile;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PublicApiController extends BaseApiController
{
    public function health(): JsonResponse
    {
        return $this->ok([
            'status' => 'healthy',
            'application' => 'EcoTrace E-Waste Management REST API',
            'version' => '1.0.0',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = EwasteCategory::where('is_active', true)
            ->withCount('items')
            ->orderBy('id')
            ->get();

        return $this->ok(EwasteCategoryResource::collection($categories), null, 200, [
            'count' => $categories->count(),
        ]);
    }

    public function home(): JsonResponse
    {
        return $this->ok([
            'categories' => EwasteCategoryResource::collection(
                EwasteCategory::where('is_active', true)->withCount('items')->orderBy('id')->get()
            ),
            'services' => $this->servicesPayload(Service::where('is_active', true)->orderBy('sort_order')->get()),
            'steps' => $this->stepsPayload(HowItWorksStep::where('is_active', true)->orderBy('step_number')->get()),
            'faqs' => $this->faqsPayload(Faq::where('is_active', true)->orderBy('sort_order')->get()),
            'testimonials' => $this->testimonialsPayload(Testimonial::where('is_active', true)->orderBy('sort_order')->get()),
            'featured_items' => PickupRequestItem::with('category')
                ->whereNotNull('item_name')
                ->latest('id')
                ->take(6)
                ->get()
                ->map(fn (PickupRequestItem $item) => [
                    'uuid' => $item->uuid,
                    'item_name' => $item->item_name,
                    'quantity' => $item->quantity,
                    'estimated_weight_kg' => $item->estimated_weight_kg,
                    'condition' => $item->condition,
                    'category' => $item->category ? [
                        'uuid' => $item->category->uuid,
                        'name' => $item->category->name,
                        'code' => $item->category->code,
                        'icon' => $item->category->icon,
                    ] : null,
                ]),
            'articles' => BlogArticle::where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get()
                ->map(fn (BlogArticle $article) => $this->blogPayload($article)),
            'statistics' => $this->statistics(),
        ]);
    }

    public function about(): JsonResponse
    {
        return $this->ok(['statistics' => $this->statistics()]);
    }

    public function services(): JsonResponse
    {
        return $this->ok([
            'services' => $this->servicesPayload(Service::where('is_active', true)->orderBy('sort_order')->get()),
            'faqs' => $this->faqsPayload(Faq::where('is_active', true)->orderBy('sort_order')->take(4)->get()),
        ]);
    }

    public function howItWorks(): JsonResponse
    {
        return $this->ok([
            'steps' => $this->stepsPayload(HowItWorksStep::where('is_active', true)->orderBy('step_number')->get()),
            'faqs' => $this->faqsPayload(Faq::where('is_active', true)->orderBy('sort_order')->take(5)->get()),
        ]);
    }

    public function faqs(): JsonResponse
    {
        return $this->ok([
            'faqs' => $this->faqsPayload(Faq::where('is_active', true)->orderBy('sort_order')->get()),
        ]);
    }

    public function gallery(Request $request): JsonResponse
    {
        $category = $request->query('category');
        $query = GalleryImage::active();

        if ($category) {
            $query->where('category', $category);
        }

        $images = $query->limit(60)->get();

        return $this->ok([
            'images' => $images->map(fn (GalleryImage $image) => [
                'uuid' => $image->uuid,
                'title' => $image->title,
                'alt_text' => $image->alt_text,
                'description' => $image->description,
                'category' => $image->category,
                'image_url' => $image->public_url,
                'is_sample' => (bool) $image->is_sample,
                'created_at' => $image->created_at?->toIso8601String(),
            ]),
            'categories' => GalleryImage::active()->distinct()->pluck('category')->sort()->values(),
            'total' => GalleryImage::active()->count(),
            'statistics' => $this->statistics(),
        ]);
    }

    public function blogIndex(Request $request): JsonResponse
    {
        $query = BlogArticle::where('is_published', true);

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $featured = null;
        if (! $category && ! $search) {
            $featured = BlogArticle::where('is_published', true)
                ->where('is_featured', true)
                ->latest('published_at')
                ->first();

            if ($featured && (! $request->has('page') || $request->query('page') == 1)) {
                $query->where('id', '!=', $featured->id);
            }
        }

        $paginated = $query->latest('published_at')->paginate(6)->withQueryString();

        return $this->ok([
            'articles' => $paginated->getCollection()->map(fn (BlogArticle $article) => $this->blogPayload($article)),
            'featured' => $featured ? $this->blogPayload($featured) : null,
            'categories' => BlogArticle::where('is_published', true)->distinct()->pluck('category'),
            'filters' => [
                'category' => $category,
                'search' => $search,
            ],
        ], null, 200, [
            'pagination' => [
                'total' => $paginated->total(),
                'per_page' => $paginated->perPage(),
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
            ],
        ]);
    }

    public function blogShow(string $slug): JsonResponse
    {
        $article = BlogArticle::where('slug', $slug)->where('is_published', true)->first();

        if (! $article) {
            return $this->fail('Article not found.', 404);
        }

        $related = BlogArticle::where('id', '!=', $article->id)
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return $this->ok([
            'article' => $this->blogPayload($article),
            'related' => $related->map(fn (BlogArticle $item) => $this->blogPayload($item)),
        ]);
    }

    public function contact(): JsonResponse
    {
        return $this->ok([
            'faqs' => $this->faqsPayload(Faq::where('is_active', true)->orderBy('sort_order')->take(4)->get()),
        ]);
    }

    public function contactSubmit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'regex:/^(?:\+91[\s\-]?)?[0-9]{5}[\s\-]?[0-9]{5}$/'],
            'subject' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Persist the inquiry by emailing the configured contact inbox.
        // Locally (MAIL_MAILER=log) the full message lands in laravel.log;
        // production uses SMTP. Failures are logged, never silently dropped.
        try {
            Mail::to(config('mail.contact_address') ?: config('mail.from.address'))
                ->send(new ContactInquiryMail($validated));
        } catch (\Throwable $e) {
            Log::error('contact_inquiry_mail_failed', [
                'subject' => $validated['subject'],
                'error' => $e->getMessage(),
            ]);

            return $this->fail('We could not deliver your inquiry right now. Please try again shortly or email us directly.', 503);
        }

        Log::info('contact_inquiry_received', ['subject' => $validated['subject']]);

        return $this->ok(null, 'Thank you! Your inquiry has been received. Our team will contact you shortly.');
    }

    public function tracking(string $referenceNo): JsonResponse
    {
        $pickupRequest = PickupRequest::with(['items.category', 'events', 'activeAssignment.partner'])
            ->where('reference_no', $referenceNo)
            ->first();

        if (! $pickupRequest) {
            return $this->fail("Collection request with reference '{$referenceNo}' was not found.", 404);
        }

        return $this->ok([
            'reference_no' => $pickupRequest->reference_no,
            'current_status' => $pickupRequest->current_status,
            'city' => $pickupRequest->pickup_city,
            'preferred_date' => $pickupRequest->preferred_date?->format('Y-m-d'),
            'items_count' => $pickupRequest->items->count(),
            'partner' => $pickupRequest->activeAssignment?->partner?->company_name ?? 'Pending allocation',
            'events' => $pickupRequest->events->map(fn ($event) => [
                'event_type' => $event->event_type,
                'event_time' => $event->event_time?->toIso8601String(),
                'weight_kg' => $event->actual_weight_kg,
                'notes' => $event->notes,
            ]),
        ]);
    }

    protected function statistics(): array
    {
        $recoveredWeight = (float) PickupRequestItem::sum('estimated_weight_kg');

        return [
            'total_weight_kg' => $recoveredWeight > 0 ? round($recoveredWeight, 1) : 0,
            'total_items_processed' => (int) PickupRequestItem::sum('quantity'),
            'completed_pickups' => (int) PickupRequest::where('current_status', 'completed')->count(),
            'verified_partners' => (int) PartnerProfile::where('verification_status', 'verified')->count(),
        ];
    }

    protected function servicesPayload($services)
    {
        return $services->map(fn (Service $service) => [
            'uuid' => $service->uuid,
            'title' => $service->title,
            'slug' => $service->slug,
            'icon' => $service->icon,
            'short_description' => $service->short_description,
            'full_description' => $service->full_description,
            'image_url' => $this->imageUrl($service->image_path),
        ]);
    }

    protected function stepsPayload($steps)
    {
        return $steps->map(fn (HowItWorksStep $step) => [
            'uuid' => $step->uuid,
            'step_number' => $step->step_number,
            'title' => $step->title,
            'description' => $step->description,
            'icon' => $step->icon,
            'badge' => $step->badge,
        ]);
    }

    protected function faqsPayload($faqs)
    {
        return $faqs->map(fn (Faq $faq) => [
            'uuid' => $faq->uuid,
            'category' => $faq->category,
            'question' => $faq->question,
            'answer' => $faq->answer,
        ]);
    }

    protected function testimonialsPayload($testimonials)
    {
        return $testimonials->map(fn (Testimonial $testimonial) => [
            'uuid' => $testimonial->uuid,
            'author_name' => $testimonial->author_name,
            'author_role' => $testimonial->author_role,
            'author_organization' => $testimonial->author_organization,
            'quote' => $testimonial->quote,
            'rating' => $testimonial->rating,
            'avatar_url' => $this->imageUrl($testimonial->avatar_image),
        ]);
    }

    protected function blogPayload(BlogArticle $article): array
    {
        return [
            'uuid' => $article->uuid,
            'title' => $article->title,
            'slug' => $article->slug,
            'category' => $article->category,
            'excerpt' => $article->excerpt,
            'content' => $article->content,
            'author_name' => $article->author_name,
            'author_role' => $article->author_role,
            'image_url' => $this->imageUrl($article->image_path),
            'reading_time_minutes' => $article->reading_time_minutes,
            'is_featured' => (bool) $article->is_featured,
            'published_at' => $article->published_at?->toIso8601String(),
        ];
    }

    protected function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return str_starts_with($path, 'http') ? $path : asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}
