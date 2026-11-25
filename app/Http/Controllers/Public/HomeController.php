<?php

namespace App\Http\Controllers\Public;

use App\Models\Article;
use App\Models\CultureArt;
use App\Models\Destination;
use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends BasePublicController
{
    public function index(Request $request): View
    {
        $this->trackPageView($request, 'home');

        $sections = HomepageSection::active()->get()->keyBy('section_key');

        $featuredDestinations = Destination::with(['category', 'translations'])
            ->where('status', 'published')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $mapDestinations = Destination::where('status', 'published')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'name', 'slug', 'region', 'latitude', 'longitude', 'featured_image', 'short_description']);

        $cultureItems = CultureArt::with(['category', 'translations'])
            ->where('status', 'published')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $latestArticles = Article::with(['category', 'translations', 'author'])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.home', [
            'sections' => $sections,
            'featuredDestinations' => $featuredDestinations,
            'mapDestinations' => $mapDestinations,
            'cultureItems' => $cultureItems,
            'latestArticles' => $latestArticles,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }
}
