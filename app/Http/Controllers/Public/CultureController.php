<?php

namespace App\Http\Controllers\Public;

use App\Models\Category;
use App\Models\CultureArt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CultureController extends BasePublicController
{
    public function index(Request $request): View
    {
        $this->trackPageView($request, 'culture_index');

        $query = CultureArt::with(['category', 'translations'])
            ->where('status', 'published');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->boolean('recommended')) {
            $query->where('is_recommended', true);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('introduction', 'like', "%{$search}%")
                    ->orWhere('cultural_region', 'like', "%{$search}%");
            });
        }

        $items = $query->recommended()->paginate(9)->withQueryString();
        $categories = Category::where('type', 'culture')->orderBy('name')->get();

        return view('public.culture.index', [
            'items' => $items,
            'categories' => $categories,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $item = CultureArt::with(['category', 'translations', 'seo'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $item->increment('view_count');
        $this->trackPageView($request, 'CultureArt', $item->id);

        $related = CultureArt::with(['category', 'translations'])
            ->where('status', 'published')
            ->where('id', '!=', $item->id)
            ->recommended()
            ->take(3)
            ->get();

        $waMessage = "Hello Kobaligids, I would love to experience or learn more about Balinese culture: {$item->localized_title}.";

        return view('public.culture.show', [
            'item' => $item,
            'related' => $related,
            'whatsappUrl' => $this->whatsappUrl($waMessage),
        ]);
    }
}
