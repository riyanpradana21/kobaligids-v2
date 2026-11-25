<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContentRevision;
use App\Models\CultureArt;
use App\Models\Destination;
use App\Models\Media;
use App\Models\SeoMetadata;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CultureArtController extends Controller
{
    public function index(Request $request): Response
    {
        $query = CultureArt::with('category')->orderBy('sort_order')->orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('cultural_region', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $items = $query->paginate(10)->withQueryString();
        $categories = Category::type('culture')->active()->get(['id', 'name']);

        return Inertia::render('CultureArts/Index', [
            'items' => $items,
            'filters' => $request->only(['search', 'category_id', 'status']),
            'categories' => $categories,
        ]);
    }

    public function create(): Response
    {
        $categories = Category::type('culture')->active()->get(['id', 'name']);
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);
        $destinations = Destination::orderBy('name')->get(['id', 'name']);

        return Inertia::render('CultureArts/Form', [
            'item' => null,
            'categories' => $categories,
            'media' => $media,
            'destinations' => $destinations,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:culture_arts,slug',
            'category_id' => 'nullable|exists:categories,id',
            'cultural_region' => 'nullable|string|max:100',
            'featured_image' => 'nullable|string',
            'introduction' => 'nullable|string',
            'full_content' => 'nullable|string',
            'historical_background' => 'nullable|string',
            'cultural_meaning' => 'nullable|string',
            'traditional_practice' => 'nullable|string',
            'references_sources' => 'nullable|string',
            'is_featured' => 'boolean',
            'status' => 'required|in:published,draft,archived',
            'sort_order' => 'integer',
            'destination_ids' => 'nullable|array',
            'destination_ids.*' => 'exists:destinations,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $item = CultureArt::create($validated);

        if (!empty($validated['destination_ids'])) {
            $item->destinations()->sync($validated['destination_ids']);
        }

        SeoMetadata::updateOrCreate(
            ['model_type' => CultureArt::class, 'model_id' => $item->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$item->title} — Balinese Culture & Arts | Kobaligids",
                'meta_description' => $validated['meta_description'] ?: $item->introduction,
                'canonical_url' => url("/culture-and-arts/{$item->slug}"),
                'og_title' => $item->title,
                'og_description' => $item->introduction,
                'og_image' => $item->featured_image,
                'schema_type' => 'Article',
            ]
        );

        ContentRevision::create([
            'content_type' => CultureArt::class,
            'content_id' => $item->id,
            'admin_id' => auth('admin')->id(),
            'revision_number' => 1,
            'updated_content' => $item->toArray(),
            'change_note' => 'Initial creation',
        ]);

        AuditLog::log('created', 'CultureArt', $item->id, ['title' => $item->title]);

        return redirect()->route('admin.culture-arts.index')->with('success', 'Culture & Arts item created successfully.');
    }

    public function edit(CultureArt $cultureArt): Response
    {
        $cultureArt->load(['category', 'destinations', 'seo', 'translations']);
        $categories = Category::type('culture')->active()->get(['id', 'name']);
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);
        $destinations = Destination::orderBy('name')->get(['id', 'name']);

        return Inertia::render('CultureArts/Form', [
            'item' => $cultureArt,
            'categories' => $categories,
            'media' => $media,
            'destinations' => $destinations,
        ]);
    }

    public function update(Request $request, CultureArt $cultureArt)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:culture_arts,slug,{$cultureArt->id}",
            'category_id' => 'nullable|exists:categories,id',
            'cultural_region' => 'nullable|string|max:100',
            'featured_image' => 'nullable|string',
            'introduction' => 'nullable|string',
            'full_content' => 'nullable|string',
            'historical_background' => 'nullable|string',
            'cultural_meaning' => 'nullable|string',
            'traditional_practice' => 'nullable|string',
            'references_sources' => 'nullable|string',
            'is_featured' => 'boolean',
            'status' => 'required|in:published,draft,archived',
            'sort_order' => 'integer',
            'destination_ids' => 'nullable|array',
            'destination_ids.*' => 'exists:destinations,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'change_note' => 'nullable|string',
        ]);

        $previous = $cultureArt->toArray();
        $cultureArt->update($validated);

        if (isset($validated['destination_ids'])) {
            $cultureArt->destinations()->sync($validated['destination_ids']);
        }

        SeoMetadata::updateOrCreate(
            ['model_type' => CultureArt::class, 'model_id' => $cultureArt->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$cultureArt->title} — Balinese Culture & Arts | Kobaligids",
                'meta_description' => $validated['meta_description'] ?: $cultureArt->introduction,
                'canonical_url' => url("/culture-and-arts/{$cultureArt->slug}"),
                'og_title' => $cultureArt->title,
                'og_description' => $cultureArt->introduction,
                'og_image' => $cultureArt->featured_image,
                'schema_type' => 'Article',
            ]
        );

        $nextRev = ($cultureArt->revisions()->max('revision_number') ?? 0) + 1;
        ContentRevision::create([
            'content_type' => CultureArt::class,
            'content_id' => $cultureArt->id,
            'admin_id' => auth('admin')->id(),
            'revision_number' => $nextRev,
            'previous_content' => $previous,
            'updated_content' => $cultureArt->fresh()->toArray(),
            'change_note' => $request->input('change_note', 'Updated culture details'),
        ]);

        AuditLog::log('updated', 'CultureArt', $cultureArt->id, ['title' => $cultureArt->title]);

        return redirect()->route('admin.culture-arts.index')->with('success', 'Culture & Arts item updated successfully.');
    }

    public function destroy(CultureArt $cultureArt)
    {
        $title = $cultureArt->title;
        $id = $cultureArt->id;

        $cultureArt->delete();

        AuditLog::log('deleted', 'CultureArt', $id, ['title' => $title]);

        return redirect()->route('admin.culture-arts.index')->with('success', "Culture item '{$title}' deleted successfully.");
    }
}
