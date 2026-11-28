<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BlogArticle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminBlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogArticle::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->query('status')) {
            if ($status === 'published') {
                $query->where('is_published', true);
            } elseif ($status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $articles = $query->orderByDesc('created_at')->paginate(8)->withQueryString();
        $categories = BlogArticle::distinct()->pluck('category')->filter()->values();

        return view('admin.blog.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        $categories = [
            'Policy & Compliance',
            'Data Security',
            'Recycling Technology',
            'Battery Tech',
            'Corporate Sustainability',
            'Enterprise ITAD',
            'Circular Economy',
        ];

        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:blog_articles,slug'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:150'],
            'author_role' => ['nullable', 'string', 'max:150'],
            'reading_time_minutes' => ['nullable', 'integer', 'min:1', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_preset' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (BlogArticle::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $imagePath = 'images/ewaste/ewaste-recycling.jpg'; // sensible default
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog', 'public');
        } elseif (!empty($validated['image_preset'])) {
            $imagePath = $validated['image_preset'];
        }

        $readingTime = $validated['reading_time_minutes'] ?? max(1, (int) ceil(str_word_count(strip_tags($validated['content'])) / 200));

        $article = BlogArticle::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author_name' => $validated['author_name'],
            'author_role' => $validated['author_role'] ?? 'Contributing Specialist',
            'image_path' => $imagePath,
            'reading_time_minutes' => $readingTime,
            'is_featured' => $request->boolean('is_featured', false),
            'is_published' => $request->boolean('is_published', true),
            'published_at' => $request->boolean('is_published', true) ? now() : null,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'blog_article_created',
            'target_type' => 'BlogArticle',
            'target_id' => $article->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['title' => $article->title, 'slug' => $article->slug],
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog article successfully published!');
    }

    public function edit(BlogArticle $blogArticle): View
    {
        $categories = [
            'Policy & Compliance',
            'Data Security',
            'Recycling Technology',
            'Battery Tech',
            'Corporate Sustainability',
            'Enterprise ITAD',
            'Circular Economy',
        ];

        return view('admin.blog.edit', [
            'article' => $blogArticle,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, BlogArticle $blogArticle): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:blog_articles,slug,' . $blogArticle->id],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:150'],
            'author_role' => ['nullable', 'string', 'max:150'],
            'reading_time_minutes' => ['nullable', 'integer', 'min:1', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_preset' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $blogArticle->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog', 'public');
        } elseif (!empty($validated['image_preset'])) {
            $imagePath = $validated['image_preset'];
        }

        $wasPublished = $blogArticle->is_published;
        $isPublished = $request->boolean('is_published', false);

        $blogArticle->update([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author_name' => $validated['author_name'],
            'author_role' => $validated['author_role'] ?? $blogArticle->author_role,
            'image_path' => $imagePath,
            'reading_time_minutes' => $validated['reading_time_minutes'] ?? $blogArticle->reading_time_minutes,
            'is_featured' => $request->boolean('is_featured', false),
            'is_published' => $isPublished,
            'published_at' => (!$wasPublished && $isPublished) ? now() : $blogArticle->published_at,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'blog_article_updated',
            'target_type' => 'BlogArticle',
            'target_id' => $blogArticle->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['title' => $blogArticle->title, 'slug' => $blogArticle->slug],
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog article updated successfully!');
    }

    public function destroy(Request $request, BlogArticle $blogArticle): RedirectResponse
    {
        $title = $blogArticle->title;
        $id = $blogArticle->id;

        $blogArticle->delete();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'blog_article_deleted',
            'target_type' => 'BlogArticle',
            'target_id' => $id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['title' => $title],
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog article deleted successfully.');
    }
}
