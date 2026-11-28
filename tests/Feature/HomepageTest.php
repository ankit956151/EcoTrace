<?php

namespace Tests\Feature;

use App\Models\EwasteCategory;
use App\Models\Faq;
use App\Models\HowItWorksStep;
use App\Models\PickupRequestItem;
use App\Models\Service;
use App\Models\Testimonial;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_shell_loads_with_static_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('EcoTrace');
        $response->assertSee('Responsible E-Waste Disposal');

        // Static section headings remain server-rendered inside the shell.
        $response->assertSee('What are you disposing of?');
        $response->assertSee('Comprehensive E-Waste Lifecycle Services');
        $response->assertSee('How the EcoTrace System Operates');
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('Why Choose EcoTrace');

        // Verify local images referenced via asset().
        $response->assertSee('images/ewaste/recycling-center.jpg');
        $response->assertSee('images/ewaste/sustainable-tech.jpg');
    }

    public function test_homepage_api_exposes_all_dynamic_sections(): void
    {
        $response = $this->getJson('/api/v1/public/home');
        $response->assertStatus(200);

        $response->assertJsonStructure([
            'success',
            'data' => [
                'categories',
                'services',
                'steps',
                'faqs',
                'testimonials',
                'featured_items',
                'statistics',
            ],
        ]);

        $category = EwasteCategory::where('is_active', true)->first();
        if ($category) {
            $response->assertJsonFragment(['name' => $category->name]);
        }

        $service = Service::where('is_active', true)->first();
        if ($service) {
            $response->assertJsonFragment(['title' => $service->title]);
        }

        $step = HowItWorksStep::where('is_active', true)->first();
        if ($step) {
            $response->assertJsonFragment(['title' => $step->title]);
        }

        $faq = Faq::where('is_active', true)->first();
        if ($faq) {
            $response->assertJsonFragment(['question' => $faq->question]);
        }

        $testimonial = Testimonial::where('is_active', true)->first();
        if ($testimonial) {
            $response->assertJsonFragment(['author_name' => $testimonial->author_name]);
        }

        $item = PickupRequestItem::whereNotNull('item_name')->latest('id')->first();
        if ($item) {
            $response->assertJsonFragment(['item_name' => $item->item_name]);
        }
    }
}
