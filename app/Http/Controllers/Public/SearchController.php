<?php

namespace App\Http\Controllers\Public;

use App\Models\Article;
use App\Models\CultureArt;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends BasePublicController
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->get('q', ''));
        $destinations = collect();
        $culture = collect();
        $articles = collect();

        if ($query !== '') {
            $destinations = Destination::with(['category', 'translations'])
                ->where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('short_description', 'like', "%{$query}%")
                        ->orWhere('region', 'like', "%{$query}%");
                })
                ->take(12)
                ->get();

            $culture = CultureArt::with(['category', 'translations'])
                ->where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('short_description', 'like', "%{$query}%");
                })
                ->take(12)
                ->get();

            $articles = Article::with(['category', 'translations'])
                ->where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%");
                })
                ->take(12)
                ->get();
        }

        return view('public.search', [
            'query' => $query,
            'destinations' => $destinations,
            'culture' => $culture,
            'articles' => $articles,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }
}
