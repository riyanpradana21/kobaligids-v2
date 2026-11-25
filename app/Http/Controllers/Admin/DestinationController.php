<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContentRevision;
use App\Models\Destination;
use App\Models\Media;
use App\Models\SeoMetadata;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DestinationController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Destination::with('category')->orderBy('sort_order')->orderByDesc('id');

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

        $destinations = $query->paginate(10)->withQueryString();
        $categories = Category::type('destination')->active()->get(['id', 'name']);
        $regions = ['South Bali', 'Central Bali', 'North Bali', 'East Bali', 'West Bali', 'Nusa Islands'];

        return Inertia::render('Destinations/Index', [
            'destinations' => $destinations,
            'filters' => $request->only(['search', 'region', 'category_id', 'status']),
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:destinations,slug',
            'category_id' => 'nullable|exists:categories,id',
            'region' => 'required|string|max:100',
            'featured_image' => 'nullable|string',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:255',
            'highlights' => 'nullable|array',
            'things_to_know' => 'nullable|array',
            'cultural_significance' => 'nullable|string',
            'visitor_info' => 'nullable|array',
            'is_featured' => 'boolean',
            'status' => 'required|in:published,draft,archived',
            'sort_order' => 'integer',
            'related_destination_ids' => 'nullable|array',
            'related_destination_ids.*' => 'exists:destinations,id',
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $destination = Destination::create($validated);

        if (!empty($validated['related_destination_ids'])) {
            $destination->relatedDestinations()->sync($validated['related_destination_ids']);
        }

        // SEO Metadata
        SeoMetadata::updateOrCreate(
            ['model_type' => Destination::class, 'model_id' => $destination->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$destination->name} — Guide & Cultural Insights | Kobaligids",
                'meta_description' => $validated['meta_description'] ?: $destination->short_description,
                'canonical_url' => url("/destinations/{$destination->slug}"),
                'og_title' => $destination->name,
                'og_description' => $destination->short_description,
                'og_image' => $destination->featured_image,
                'schema_type' => 'TouristAttraction',
            ]
        );

        // Content Revision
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:destinations,slug,{$destination->id}",
            'category_id' => 'nullable|exists:categories,id',
            'region' => 'required|string|max:100',
            'featured_image' => 'nullable|string',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:255',
            'highlights' => 'nullable|array',
            'things_to_know' => 'nullable|array',
            'cultural_significance' => 'nullable|string',
            'visitor_info' => 'nullable|array',
            'is_featured' => 'boolean',
            'status' => 'required|in:published,draft,archived',
            'sort_order' => 'integer',
            'related_destination_ids' => 'nullable|array',
            'related_destination_ids.*' => 'exists:destinations,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'change_note' => 'nullable|string',
        ]);

        $previous = $destination->toArray();
        $destination->update($validated);

        if (isset($validated['related_destination_ids'])) {
            $destination->relatedDestinations()->sync($validated['related_destination_ids']);
        }

        // SEO Metadata
        SeoMetadata::updateOrCreate(
            ['model_type' => Destination::class, 'model_id' => $destination->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$destination->name} — Guide & Cultural Insights | Kobaligids",
                'meta_description' => $validated['meta_description'] ?: $destination->short_description,
                'canonical_url' => url("/destinations/{$destination->slug}"),
                'og_title' => $destination->name,
                'og_description' => $destination->short_description,
                'og_image' => $destination->featured_image,
                'schema_type' => 'TouristAttraction',
            ]
        );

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

    public function destroy(Destination $destination)
    {
        $name = $destination->name;
        $id = $destination->id;

        $destination->delete();

        AuditLog::log('deleted', 'Destination', $id, ['name' => $name]);

        return redirect()->route('admin.destinations.index')->with('success', "Destination '{$name}' deleted successfully.");
    }
}
