<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicGalleryTest extends TestCase
{
    public function test_public_gallery_page_renders(): void
    {
        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('photographed end to end');
    }

    public function test_gallery_lists_seeded_images(): void
    {
        if (! GalleryImage::active()->exists()) {
            $this->markTestSkipped('No seeded gallery images in this database.');
        }

        $this->getJson('/api/v1/public/gallery')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => GalleryImage::active()->first()->title]);
    }

    public function test_gallery_category_filter_works(): void
    {
        if (! GalleryImage::active()->exists()) {
            $this->markTestSkipped('No seeded gallery images in this database.');
        }

        $category = GalleryImage::active()->first()->category;
        $this->getJson('/api/v1/public/gallery?category=' . urlencode($category))
            ->assertStatus(200)
            ->assertJsonFragment(['category' => $category]);
    }

    public function test_guests_cannot_manage_the_gallery(): void
    {
        $this->get('/admin/gallery')->assertRedirect('/login');
        $this->get('/admin/gallery/create')->assertRedirect('/login');
        $this->post('/admin/gallery', [])->assertRedirect('/login');
    }

    public function test_admin_can_upload_update_and_delete_gallery_image(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $title = 'GalleryTest Probe ' . uniqid();

        $this->post('/admin/gallery', [
            'title' => $title,
            'alt_text' => 'Probe image alt text',
            'category' => 'Operations',
            'image' => UploadedFile::fake()->image('probe.jpg', 800, 600),
            'is_active' => '1',
        ])->assertRedirect(route('admin.gallery.index'));

        $image = GalleryImage::where('title', $title)->firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($image->image_path));
        $this->assertTrue((bool) $image->is_active);

        $this->getJson('/api/v1/public/gallery')->assertJsonFragment(['title' => $title]);

        $this->put(route('admin.gallery.update', $image), [
            'title' => $title . ' v2',
            'category' => 'Operations',
            'is_active' => '1',
        ])->assertRedirect(route('admin.gallery.index'));

        $this->assertSame($title . ' v2', $image->fresh()->title);

        $this->delete(route('admin.gallery.destroy', $image))->assertRedirect();
        $this->assertDatabaseMissing('gallery_images', ['id' => $image->id]);
    }
}
