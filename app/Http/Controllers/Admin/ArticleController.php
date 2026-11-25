<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContentRevision;
use App\Models\CultureArt;
use App\Models\Destination;
use App\Models\Media;
use App\Models\SeoMetadata;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Article::with(['category', 'author'])->orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $articles = $query->paginate(10)->withQueryString();
        $categories = Category::type('journal')->active()->get(['id', 'name']);

        return Inertia::render('Articles/Index', [
            'articles' => $articles,
            'filters' => $request->only(['search', 'category_id', 'status']),
            'categories' => $categories,
        ]);
    }

    public function create(): Response
    {
        $categories = Category::type('journal')->active()->get(['id', 'name']);
        $tags = Tag::orderBy('name')->get(['id', 'name']);
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);
        $destinations = Destination::orderBy('name')->get(['id', 'name']);
        $cultureArts = CultureArt::orderBy('title')->get(['id', 'title']);

        return Inertia::render('Articles/Form', [
            'article' => null,
            'categories' => $categories,
            'tags' => $tags,
            'media' => $media,
            'destinations' => $destinations,
            'cultureArts' => $cultureArts,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'reading_time_minutes' => 'integer|min:1',
            'is_featured' => 'boolean',
            'status' => 'required|in:published,draft,archived',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'destination_ids' => 'nullable|array',
            'destination_ids.*' => 'exists:destinations,id',
            'culture_art_ids' => 'nullable|array',
            'culture_art_ids.*' => 'exists:culture_arts,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['author_id'] = auth('admin')->id();

        $article = Article::create($validated);

        if (!empty($validated['tag_ids'])) {
            $article->tags()->sync($validated['tag_ids']);
        }
        if (!empty($validated['destination_ids'])) {
            $article->destinations()->sync($validated['destination_ids']);
        }
        if (!empty($validated['culture_art_ids'])) {
            $article->cultureArts()->sync($validated['culture_art_ids']);
        }

        SeoMetadata::updateOrCreate(
            ['model_type' => Article::class, 'model_id' => $article->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$article->title} | Kobaligids Journal",
                'meta_description' => $validated['meta_description'] ?: $article->excerpt,
                'canonical_url' => url("/journal/{$article->slug}"),
                'og_title' => $article->title,
                'og_description' => $article->excerpt,
                'og_image' => $article->featured_image,
                'schema_type' => 'Article',
            ]
        );

        ContentRevision::create([
            'content_type' => Article::class,
            'content_id' => $article->id,
            'admin_id' => auth('admin')->id(),
            'revision_number' => 1,
            'updated_content' => $article->toArray(),
            'change_note' => 'Initial article publication',
        ]);

        AuditLog::log('created', 'Article', $article->id, ['title' => $article->title]);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(Article $article): Response
    {
        $article->load(['category', 'tags', 'destinations', 'cultureArts', 'seo', 'translations']);
        $categories = Category::type('journal')->active()->get(['id', 'name']);
        $tags = Tag::orderBy('name')->get(['id', 'name']);
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);
        $destinations = Destination::orderBy('name')->get(['id', 'name']);
        $cultureArts = CultureArt::orderBy('title')->get(['id', 'title']);

        return Inertia::render('Articles/Form', [
            'article' => $article,
            'categories' => $categories,
            'tags' => $tags,
            'media' => $media,
            'destinations' => $destinations,
            'cultureArts' => $cultureArts,
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:articles,slug,{$article->id}",
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'reading_time_minutes' => 'integer|min:1',
            'is_featured' => 'boolean',
            'status' => 'required|in:published,draft,archived',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'destination_ids' => 'nullable|array',
            'destination_ids.*' => 'exists:destinations,id',
            'culture_art_ids' => 'nullable|array',
            'culture_art_ids.*' => 'exists:culture_arts,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'change_note' => 'nullable|string',
        ]);

        $previous = $article->toArray();
        $article->update($validated);

        if (isset($validated['tag_ids'])) {
            $article->tags()->sync($validated['tag_ids']);
        }
        if (isset($validated['destination_ids'])) {
            $article->destinations()->sync($validated['destination_ids']);
        }
        if (isset($validated['culture_art_ids'])) {
            $article->cultureArts()->sync($validated['culture_art_ids']);
        }

        SeoMetadata::updateOrCreate(
            ['model_type' => Article::class, 'model_id' => $article->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$article->title} | Kobaligids Journal",
                'meta_description' => $validated['meta_description'] ?: $article->excerpt,
                'canonical_url' => url("/journal/{$article->slug}"),
                'og_title' => $article->title,
                'og_description' => $article->excerpt,
                'og_image' => $article->featured_image,
                'schema_type' => 'Article',
            ]
        );

        $nextRev = ($article->revisions()->max('revision_number') ?? 0) + 1;
        ContentRevision::create([
            'content_type' => Article::class,
            'content_id' => $article->id,
            'admin_id' => auth('admin')->id(),
            'revision_number' => $nextRev,
            'previous_content' => $previous,
            'updated_content' => $article->fresh()->toArray(),
            'change_note' => $request->input('change_note', 'Updated article'),
        ]);

        AuditLog::log('updated', 'Article', $article->id, ['title' => $article->title]);

        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        $title = $article->title;
        $id = $article->id;

        $article->delete();

        AuditLog::log('deleted', 'Article', $id, ['title' => $title]);

        return redirect()->route('admin.articles.index')->with('success', "Article '{$title}' deleted successfully.");
    }
}
