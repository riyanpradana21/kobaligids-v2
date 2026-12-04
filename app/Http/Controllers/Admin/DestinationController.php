<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContentRevision;
use App\Models\Destination;
use App\Models\Media;
use App\Models\SeoMetadata;
use App\Services\TravelRatingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DestinationController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Destination::with('category')
            ->orderByDesc('is_recommended')
            ->orderByDesc('rating')
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('region')) {
            $query->where('region', $request->input('region'));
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

        $destinations = $query->paginate(10)->withQueryString();
        $categories = Category::type('destination')->active()->get(['id', 'name']);
        $regions = ['South Bali', 'Central Bali', 'North Bali', 'East Bali', 'West Bali', 'Nusa Islands'];

        return Inertia::render('Destinations/Index', [
            'destinations' => $destinations,
            'filters' => $request->only(['search', 'region', 'category_id', 'status', 'recommended']),
            'categories' => $categories,
            'regions' => $regions,
        ]);
    }

    public function create(): Response
    {
        $categories = Category::type('destination')->active()->get(['id', 'name']);
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);
        $otherDestinations = Destination::orderBy('name')->get(['id', 'name']);
        $regions = ['South Bali', 'Central Bali', 'North Bali', 'East Bali', 'West Bali', 'Nusa Islands'];

        return Inertia::render('Destinations/Form', [
            'destination' => null,
            'categories' => $categories,
            'media' => $media,
            'otherDestinations' => $otherDestinations,
            'regions' => $regions,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $destination = Destination::create($validated);

        if (!empty($validated['related_destination_ids'])) {
            $destination->relatedDestinations()->sync($validated['related_destination_ids']);
        }

        $this->syncTranslations($destination, $request->input('translations', []));
        $this->syncSeo($destination, $request->input('seo', []));

        ContentRevision::create([
            'content_type' => Destination::class,
            'content_id' => $destination->id,
            'admin_id' => auth('admin')->id(),
            'revision_number' => 1,
            'updated_content' => $destination->toArray(),
            'change_note' => 'Initial creation',
        ]);

        AuditLog::log('created', 'Destination', $destination->id, ['name' => $destination->name]);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created successfully.');
    }

    public function edit(Destination $destination): Response
    {
        $destination->load(['category', 'relatedDestinations', 'seo', 'translations']);
        $categories = Category::type('destination')->active()->get(['id', 'name']);
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);
        $otherDestinations = Destination::where('id', '!=', $destination->id)->orderBy('name')->get(['id', 'name']);
        $regions = ['South Bali', 'Central Bali', 'North Bali', 'East Bali', 'West Bali', 'Nusa Islands'];

        return Inertia::render('Destinations/Form', [
            'destination' => $destination,
            'categories' => $categories,
            'media' => $media,
            'otherDestinations' => $otherDestinations,
            'regions' => $regions,
        ]);
    }

    public function update(Request $request, Destination $destination)
    {
        $validated = $this->validateRequest($request, $destination->id);

        $previous = $destination->toArray();
        $destination->update($validated);

        if (isset($validated['related_destination_ids'])) {
            $destination->relatedDestinations()->sync($validated['related_destination_ids']);
        }

        $this->syncTranslations($destination, $request->input('translations', []));
        $this->syncSeo($destination, $request->input('seo', []));

        $nextRevNumber = ($destination->revisions()->max('revision_number') ?? 0) + 1;
        ContentRevision::create([
            'content_type' => Destination::class,
            'content_id' => $destination->id,
            'admin_id' => auth('admin')->id(),
            'revision_number' => $nextRevNumber,
            'previous_content' => $previous,
            'updated_content' => $destination->fresh()->toArray(),
            'change_note' => $request->input('change_note', 'Updated destination details'),
        ]);

        AuditLog::log('updated', 'Destination', $destination->id, ['name' => $destination->name]);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated successfully.');
    }

    public function syncRating(Destination $destination, TravelRatingService $ratingService)
    {
        $result = $ratingService->fetchPlaceRating(
            $destination->name,
            $destination->google_place_id,
            $destination->rating,
            $destination->review_count
        );

        $destination->update([
            'rating' => $result['rating'],
            'review_count' => $result['review_count'],
            'rating_source' => $result['rating_source'],
            'google_place_id' => $result['google_place_id'],
            'google_maps_url' => $result['google_maps_url'],
            'is_recommended' => $result['rating'] >= 4.7,
        ]);

        AuditLog::log('synced_rating', 'Destination', $destination->id, $result);

        $msg = $result['synced_live']
            ? "Synced live Google rating ({$result['rating']}★ / {$result['review_count']} reviews) for {$destination->name}."
            : "Verified rating ({$result['rating']}★ / {$result['review_count']} reviews) applied for {$destination->name}. Add GOOGLE_PLACES_API_KEY in .env for live sync.";

        return back()->with('success', $msg);
    }

    public function destroy(Destination $destination)
    {
        $name = $destination->name;
        $id = $destination->id;

        $destination->delete();

        AuditLog::log('deleted', 'Destination', $id, ['name' => $name]);

        return redirect()->route('admin.destinations.index')->with('success', "Destination '{$name}' deleted successfully.");
    }

    private function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        $slugRule = $ignoreId
            ? "required|string|max:255|unique:destinations,slug,{$ignoreId}"
            : 'nullable|string|max:255|unique:destinations,slug';

        return $request->validate([
            'name' => 'required|string|max:255',
            'slug' => $slugRule,
            'category_id' => 'nullable|exists:categories,id',
            'region' => 'required|string|max:100',
            'featured_image' => 'nullable|string',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:255',
            'location_details' => 'nullable|array',
            'highlights' => 'nullable|array',
            'things_to_know' => 'nullable|array',
            'cultural_significance' => 'nullable|string',
            'visitor_info' => 'nullable|array',
            'travel_details' => 'nullable|array',
            'is_featured' => 'boolean',
            'is_recommended' => 'boolean',
            'rating' => 'nullable|numeric|min:1|max:5',
            'review_count' => 'nullable|integer|min:0',
            'rating_source' => 'nullable|string|max:60',
            'google_place_id' => 'nullable|string|max:255',
            'google_maps_url' => 'nullable|string|max:500',
            'status' => 'required|in:published,draft,archived',
            'sort_order' => 'integer',
            'related_destination_ids' => 'nullable|array',
            'related_destination_ids.*' => 'exists:destinations,id',
        ]);
    }

    private function syncTranslations(Destination $destination, array $translations): void
    {
        foreach (['nl', 'id', 'fr'] as $locale) {
            $t = $translations[$locale] ?? null;
            if (!$t || (empty($t['name']) && empty($t['short_description']) && empty($t['full_description']))) {
                continue;
            }

            $destination->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $t['name'] ?: $destination->name,
                    'slug' => Str::slug(($t['name'] ?: $destination->name) . '-' . $locale),
                    'short_description' => $t['short_description'] ?? null,
                    'full_description' => $t['full_description'] ?? null,
                    'cultural_significance' => $t['cultural_significance'] ?? null,
                    'location_details' => $t['location_details'] ?? null,
                    'travel_details' => $t['travel_details'] ?? null,
                    'status' => 'completed',
                ]
            );
        }
    }

    private function syncSeo(Destination $destination, array $seo): void
    {
        SeoMetadata::updateOrCreate(
            ['model_type' => Destination::class, 'model_id' => $destination->id, 'locale' => 'en'],
            [
                'meta_title' => ($seo['meta_title'] ?? null) ?: "{$destination->name} — Guide & Cultural Insights | Kobaligids",
                'meta_description' => ($seo['meta_description'] ?? null) ?: $destination->short_description,
                'meta_keywords' => $seo['meta_keywords'] ?? null,
                'canonical_url' => url("/destinations/{$destination->slug}"),
                'og_title' => $destination->name,
                'og_description' => $destination->short_description,
                'og_image' => $destination->featured_image,
                'schema_type' => 'TouristAttraction',
            ]
        );
    }
}
