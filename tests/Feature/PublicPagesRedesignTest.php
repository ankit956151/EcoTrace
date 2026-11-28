<?php

namespace Tests\Feature;

use App\Models\BlogArticle;
use App\Models\Service;
use Tests\TestCase;

class PublicPagesRedesignTest extends TestCase
{
    public function test_all_six_public_pages_render_with_new_branding(): void
    {
        // 1. Home
        $resHome = $this->get('/');
        $resHome->assertStatus(200);
        $resHome->assertSee('images/brand/ecotrace-logo.png');
        $resHome->assertSee('Request E-Waste Collection');

        // 2. About
        $resAbout = $this->get('/about');
        $resAbout->assertStatus(200);
        $resAbout->assertSee('Our Mission');
        $resAbout->assertSee('Our Vision');
        $resAbout->assertSee('The Growing Electronic Waste Emergency');
        $resAbout->assertSee('The EcoTrace Approach to High-Integrity Recovery');

        // 3. Services
        $resServices = $this->get('/services');
        $resServices->assertStatus(200);
        $resServices->assertSee('Specialized E-Waste Lifecycle Services');
        $resServices->assertSee('Residential vs Enterprise Service Matrix');
        $firstService = Service::where('is_active', true)->first();
        if ($firstService) {
            $this->getJson('/api/v1/public/services')
                ->assertStatus(200)
                ->assertJsonFragment(['title' => $firstService->title]);
        }

        // 4. How It Works
        $resHow = $this->get('/how-it-works');
        $resHow->assertStatus(200);
        $steps = $this->getJson('/api/v1/public/how-it-works')->assertStatus(200)->json('data.steps');
        $this->assertNotEmpty($steps);

        // 5. Blog Listing
        $resBlog = $this->get('/blog');
        $resBlog->assertStatus(200);
        $resBlog->assertSee('E-Waste Knowledge');
        $firstArticle = BlogArticle::where('is_published', true)->first();
        if ($firstArticle) {
            $this->getJson('/api/v1/public/blog')
                ->assertStatus(200)
                ->assertJsonFragment(['slug' => $firstArticle->slug]);
        }

        // 6. Contact
        $resContact = $this->get('/contact');
        $resContact->assertStatus(200);
        $resContact->assertSee('Get in Touch with Our Team');
        $resContact->assertSee('Direct Contact Channels');
        $resContact->assertSee('support@ecotrace.test');
        $resContact->assertSee('+91 1800 233 4567');
    }

    public function test_blog_search_and_category_filtering(): void
    {
        $response = $this->getJson('/api/v1/public/blog?search=lithium');
        $response->assertStatus(200);
        $this->assertNotEmpty($response->json('data.articles'));

        $responseCat = $this->getJson('/api/v1/public/blog?category=' . urlencode('Policy & Compliance'));
        $responseCat->assertStatus(200);
    }

    public function test_blog_detail_page_loads_with_article_content(): void
    {
        $article = BlogArticle::where('is_published', true)->first();
        if ($article) {
            $this->get('/blog/' . $article->slug)->assertStatus(200);

            $this->getJson('/api/v1/public/blog/' . $article->slug)
                ->assertStatus(200)
                ->assertJsonFragment(['title' => $article->title])
                ->assertJsonFragment(['author_name' => $article->author_name]);
        }
    }

    public function test_contact_form_submission_with_validation(): void
    {
        // Validation failure
        $resFail = $this->postJson('/api/v1/public/contact', []);
        $resFail->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        // Successful submission
        $resSuccess = $this->postJson('/api/v1/public/contact', [
            'name' => 'Ankit Sharma',
            'email' => 'ankit@example.com',
            'phone' => '+91 98765 43210',
            'subject' => 'residential',
            'message' => 'I have 2 old laptops and 3 smartphones for doorstep collection.',
        ]);
        $resSuccess->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_icon_component_and_emoji_free_frontend(): void
    {
        // 1. Verify Blade Icon Component renders Lucide SVGs cleanly
        $renderedRecycle = (string) $this->blade('<x-icon name="recycle" class="w-6 h-6 text-emerald-500" />');
        $this->assertStringContainsString('<svg', $renderedRecycle);
        $this->assertStringContainsString('class="w-6 h-6 text-emerald-500"', $renderedRecycle);
        $this->assertStringContainsString('viewBox="0 0 24 24"', $renderedRecycle);

        // Verify fallback & emoji map backward compatibility
        $renderedEmojiMap = (string) $this->blade('<x-icon name="📱" />');
        $this->assertStringContainsString('<svg', $renderedEmojiMap);
        $this->assertStringContainsString('<rect width="14" height="20" x="5" y="2"', $renderedEmojiMap);

        // 2. Verify all public pages are free of unrendered emojis
        $pages = ['/', '/about', '/services', '/how-it-works', '/blog', '/contact'];
        $disallowedEmojis = ['♻️', '🌱', '🎯', '🌍', '⚠️', '🔥', '📉', '💰', '🛡️', '📜', '📍', '🔍', '✉️', '📞'];

        foreach ($pages as $page) {
            $response = $this->get($page);
            $response->assertStatus(200);
            $content = $response->getContent();

            foreach ($disallowedEmojis as $emoji) {
                $this->assertStringNotContainsString(
                    $emoji,
                    $content,
                    "Found disallowed emoji {$emoji} in {$page}"
                );
            }
        }
    }
}
