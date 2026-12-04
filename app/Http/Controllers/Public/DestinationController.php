<?php

namespace App\Http\Controllers\Public;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends BasePublicController
{
    public function index(Request $request): View
    {
        $this->trackPageView($request, 'destination_index');

        $query = Destination::with(['category', 'translations'])
            ->where('status', 'published');

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->boolean('recommended')) {
            $query->where('is_recommended', true);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $destinations = $query->recommended()->paginate(9)->withQueryString();
        $regions = Destination::where('status', 'published')->whereNotNull('region')->distinct()->pluck('region');
        $categories = Category::where('type', 'destination')->orderBy('name')->get();

        return view('public.destinations.index', [
            'destinations' => $destinations,
            'regions' => $regions,
            'categories' => $categories,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $destination = Destination::with(['category', 'translations', 'seo'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $destination->increment('view_count');
        $this->trackPageView($request, 'Destination', $destination->id);

        $relatedDestinations = Destination::with(['category', 'translations'])
            ->where('status', 'published')
            ->where('id', '!=', $destination->id)
            ->where(function ($q) use ($destination) {
                $q->where('region', $destination->region)
                    ->orWhere('category_id', $destination->category_id);
            })
            ->recommended()
            ->take(3)
            ->get();

        $waMessage = "Hello Kobaligids, I am interested in learning more about {$destination->localized_name} in {$destination->region}, Bali.";

        return view('public.destinations.show', [
            'destination' => $destination,
            'relatedDestinations' => $relatedDestinations,
            'whatsappUrl' => $this->whatsappUrl($waMessage),
        ]);
    }
}
