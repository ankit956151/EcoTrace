<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminGalleryController extends Controller
{
    public function index(): View
    {
        $images = GalleryImage::orderBy('sort_order')->orderByDesc('id')->paginate(12);

        return view('admin.gallery.index', compact('images'));
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'category' => ['required', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        $image = GalleryImage::create([
            'title' => $validated['title'],
            'alt_text' => $validated['alt_text'] ?? null,
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'image_path' => $path,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->logAudit('gallery_image_created', $image, ['title' => $image->title]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image uploaded and published.');
    }

    public function edit(GalleryImage $galleryImage): View
    {
        return view('admin.gallery.edit', ['image' => $galleryImage]);
    }

    public function update(Request $request, GalleryImage $galleryImage): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'category' => ['required', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        if ($request->hasFile('image')) {
            $oldPath = $galleryImage->image_path;
            $galleryImage->image_path = $request->file('image')->store('gallery', 'public');

            // Never delete seeded public/ assets — only files living on the public disk
            if (str_starts_with($oldPath, 'gallery/')) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $galleryImage->fill([
            'title' => $validated['title'],
            'alt_text' => $validated['alt_text'] ?? null,
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);
        $galleryImage->is_active = $request->boolean('is_active');
        $galleryImage->is_sample = false;
        $galleryImage->save();

        $this->logAudit('gallery_image_updated', $galleryImage, ['title' => $galleryImage->title]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        $path = $galleryImage->image_path;
        $galleryImage->delete();

        if (str_starts_with($path, 'gallery/')) {
            Storage::disk('public')->delete($path);
        }

        $this->logAudit('gallery_image_deleted', $galleryImage, ['path' => $path]);

        return back()->with('success', 'Gallery image removed.');
    }

    private function logAudit(string $action, GalleryImage $image, array $metadata): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'target_type' => 'GalleryImage',
            'target_id' => $image->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $metadata + ['uuid' => $image->uuid],
        ]);
    }
}
