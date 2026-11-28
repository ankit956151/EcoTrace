<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\EwasteCategory;
use App\Models\Faq;
use App\Models\HowItWorksStep;
use App\Models\PartnerProfile;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $categories = EwasteCategory::where('is_active', true)->withCount('items')->orderBy('id')->get();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $steps = HowItWorksStep::where('is_active', true)->orderBy('step_number')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $articles = BlogArticle::where('is_published', true)->latest('published_at')->take(3)->get();
        
        $recoveredWeight = (float) PickupRequestItem::sum('estimated_weight_kg');
        $statistics = [
            'total_weight_kg' => $recoveredWeight > 0 ? round($recoveredWeight, 1) : 0,
            'total_items_processed' => (int) PickupRequestItem::sum('quantity'),
            'completed_pickups' => (int) PickupRequest::where('current_status', 'completed')->count(),
            'verified_partners' => (int) PartnerProfile::where('verification_status', 'verified')->count(),
            'co2_reduced_kg' => round(($recoveredWeight > 0 ? $recoveredWeight : 480) * 1.44, 1),
        ];

        return view('public.home', compact(
            'categories',
            'services',
            'steps',
            'faqs',
            'testimonials',
            'articles',
            'statistics'
        ));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function services(): View
    {
        return view('public.services');
    }

    public function howItWorks(): View
    {
        return view('public.how-it-works');
    }

    public function blogIndex(): View
    {
        return view('public.blog.index');
    }

    public function blogShow(): View
    {
        return view('public.blog.show');
    }

    public function gallery(): View
    {
        return view('public.gallery');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function faq(): View
    {
        return view('public.faq');
    }

    public function privacy(): View
    {
        return view('public.privacy');
    }

    public function terms(): View
    {
        return view('public.terms');
    }
}
