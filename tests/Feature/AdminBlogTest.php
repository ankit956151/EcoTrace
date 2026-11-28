<?php

namespace Tests\Feature;

use App\Models\BlogArticle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guests_cannot_access_admin_blog(): void
    {
        $this->get('/admin/blog')->assertRedirect('/login');
        $this->get('/admin/blog/create')->assertRedirect('/login');
        $this->post('/admin/blog', [])->assertRedirect('/login');
    }

    public function test_admin_can_view_blog_index_and_articles(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $response = $this->get('/admin/blog');
        $response->assertStatus(200);
        $response->assertSee('Editorial &amp; Knowledge Base', false);
        $response->assertSee('Understanding India E-Waste Management Rules');
    }

    public function test_admin_can_create_new_blog_article(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $response = $this->post('/admin/blog', [
            'title' => 'Emerging Circular Standards for Enterprise Hardware',
            'slug' => 'emerging-circular-standards-enterprise-hardware',
            'category' => 'Circular Economy',
            'excerpt' => 'A strategic outlook on secondary material markets and IT lifecycle stewardship.',
            'content' => '<p>Modern enterprise hardware lifecycle management requires rigorous circularity standards.</p>',
            'author_name' => 'Dr. Ananya Sen',
            'author_role' => 'Senior Environmental Fellow',
            'image_preset' => 'images/ewaste/sustainable-tech.jpg',
            'reading_time_minutes' => 5,
            'is_published' => '1',
            'is_featured' => '0',
        ]);

        $response->assertRedirect('/admin/blog');

        $this->assertDatabaseHas('blog_articles', [
            'slug' => 'emerging-circular-standards-enterprise-hardware',
            'title' => 'Emerging Circular Standards for Enterprise Hardware',
        ]);

        // Verify API immediately reflects this article
        $apiResp = $this->getJson('/api/v1/public/blog/emerging-circular-standards-enterprise-hardware');
        $apiResp->assertStatus(200);
        $apiResp->assertJsonPath('data.article.title', 'Emerging Circular Standards for Enterprise Hardware');
    }

    public function test_admin_can_update_blog_article(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $article = BlogArticle::firstOrFail();

        $response = $this->put(route('admin.blog.update', $article), [
            'title' => 'Updated Article Title for Testing',
            'slug' => $article->slug,
            'category' => $article->category,
            'excerpt' => $article->excerpt,
            'content' => $article->content,
            'author_name' => $article->author_name,
            'author_role' => $article->author_role,
            'image_preset' => 'images/ewaste/ewaste-recycling.jpg',
            'reading_time_minutes' => 9,
            'is_published' => '1',
        ]);

        $response->assertRedirect('/admin/blog');
        $this->assertSame('Updated Article Title for Testing', $article->fresh()->title);
        $this->assertSame(9, $article->fresh()->reading_time_minutes);
    }

    public function test_admin_can_delete_blog_article(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $article = BlogArticle::create([
            'title' => 'Temporary Article to Delete',
            'slug' => 'temporary-article-to-delete',
            'category' => 'Data Security',
            'excerpt' => 'Temporary excerpt.',
            'content' => '<p>Temporary content.</p>',
            'author_name' => 'Admin User',
            'author_role' => 'Lead Admin',
            'image_path' => 'images/ewaste/components.jpg',
            'reading_time_minutes' => 3,
            'is_published' => true,
        ]);

        $response = $this->delete(route('admin.blog.destroy', $article));
        $response->assertRedirect('/admin/blog');

        $this->assertDatabaseMissing('blog_articles', [
            'id' => $article->id,
        ]);
    }
}
