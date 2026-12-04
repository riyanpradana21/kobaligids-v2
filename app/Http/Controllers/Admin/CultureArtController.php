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
use App\Services\TravelRatingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CultureArtController extends Controller
{
    public function index(Request $request): Response
    {
        $query = CultureArt::with('category')
            ->orderByDesc('is_recommended')
            ->orderByDesc('rating')
            ->orderBy('sort_order')
            ->orderByDesc('id');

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

        if ($request->boolean('recommended')) {
            $query->where('is_recommended', true);
        }

        $items = $query->paginate(10)->withQueryString();
        $categories = Category::type('culture')->active()->get(['id', 'name']);

        return Inertia::render('CultureArts/Index', [
            'items' => $items,
            'filters' => $request->only(['search', 'category_id', 'status', 'recommended']),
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
        $validated = $this->validateRequest($request);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $item = CultureArt::create($validated);

        if (!empty($validated['destination_ids'])) {
            $item->destinations()->sync($validated['destination_ids']);
        }

        $this->syncTranslations($item, $request->input('translations', []));
        $this->syncSeo($item, $request->input('seo', []));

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
        $validated = $this->validateRequest($request, $cultureArt->id);

        $previous = $cultureArt->toArray();
        $cultureArt->update($validated);

        if (isset($validated['destination_ids'])) {
            $cultureArt->destinations()->sync($validated['destination_ids']);
        }

        $this->syncTranslations($cultureArt, $request->input('translations', []));
        $this->syncSeo($cultureArt, $request->input('seo', []));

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

    public function syncRating(CultureArt $cultureArt, TravelRatingService $ratingService)
    {
        $result = $ratingService->fetchPlaceRating(
            $cultureArt->title,
            $cultureArt->google_place_id,
            $cultureArt->rating,
            $cultureArt->review_count
        );

        $cultureArt->update([
            'rating' => $result['rating'],
            'review_count' => $result['review_count'],
            'rating_source' => $result['rating_source'],
            'google_place_id' => $result['google_place_id'],
            'google_maps_url' => $result['google_maps_url'],
            'is_recommended' => $result['rating'] >= 4.7,
        ]);

        AuditLog::log('synced_rating', 'CultureArt', $cultureArt->id, $result);

        $msg = $result['synced_live']
            ? "Synced live Google rating ({$result['rating']}★ / {$result['review_count']} reviews) for {$cultureArt->title}."
            : "Verified rating ({$result['rating']}★ / {$result['review_count']} reviews) applied for {$cultureArt->title}. Add GOOGLE_PLACES_API_KEY in .env for live sync.";

        return back()->with('success', $msg);
    }

    public function destroy(CultureArt $cultureArt)
    {
        $title = $cultureArt->title;
        $id = $cultureArt->id;

        $cultureArt->delete();

        AuditLog::log('deleted', 'CultureArt', $id, ['title' => $title]);

        return redirect()->route('admin.culture-arts.index')->with('success', "Culture item '{$title}' deleted successfully.");
    }

    private function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        $slugRule = $ignoreId
            ? "required|string|max:255|unique:culture_arts,slug,{$ignoreId}"
            : 'nullable|string|max:255|unique:culture_arts,slug';

        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => $slugRule,
            'category_id' => 'nullable|exists:categories,id',
            'cultural_region' => 'nullable|string|max:100',
            'location_details' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'introduction' => 'nullable|string',
            'full_content' => 'nullable|string',
            'historical_background' => 'nullable|string',
            'cultural_meaning' => 'nullable|string',
            'traditional_practice' => 'nullable|string',
            'references_sources' => 'nullable|string',
            'event_details' => 'nullable|array',
            'is_featured' => 'boolean',
            'is_recommended' => 'boolean',
            'rating' => 'nullable|numeric|min:1|max:5',
            'review_count' => 'nullable|integer|min:0',
            'rating_source' => 'nullable|string|max:60',
            'google_place_id' => 'nullable|string|max:255',
            'google_maps_url' => 'nullable|string|max:500',
            'status' => 'required|in:published,draft,archived',
            'sort_order' => 'integer',
            'destination_ids' => 'nullable|array',
            'destination_ids.*' => 'exists:destinations,id',
        ]);
    }

    private function syncTranslations(CultureArt $item, array $translations): void
    {
        foreach (['nl', 'id', 'fr'] as $locale) {
            $t = $translations[$locale] ?? null;
            if (!$t || (empty($t['title']) && empty($t['introduction']) && empty($t['full_content']))) {
                continue;
            }

            $item->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $t['title'] ?: $item->title,
                    'slug' => Str::slug(($t['title'] ?: $item->title) . '-' . $locale),
                    'introduction' => $t['introduction'] ?? null,
                    'full_content' => $t['full_content'] ?? null,
                    'historical_background' => $t['historical_background'] ?? null,
                    'cultural_meaning' => $t['cultural_meaning'] ?? null,
                    'traditional_practice' => $t['traditional_practice'] ?? null,
                    'location_details' => $t['location_details'] ?? null,
                    'event_details' => $t['event_details'] ?? null,
                    'status' => 'completed',
                ]
            );
        }
    }

    private function syncSeo(CultureArt $item, array $seo): void
    {
        SeoMetadata::updateOrCreate(
            ['model_type' => CultureArt::class, 'model_id' => $item->id, 'locale' => 'en'],
            [
                'meta_title' => ($seo['meta_title'] ?? null) ?: "{$item->title} — Balinese Culture & Arts | Kobaligids",
                'meta_description' => ($seo['meta_description'] ?? null) ?: $item->introduction,
                'canonical_url' => url("/culture-arts/{$item->slug}"),
                'og_title' => $item->title,
                'og_description' => $item->introduction,
                'og_image' => $item->featured_image,
                'schema_type' => 'Article',
            ]
        );
    }
}
