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

        // Show strictly 5 top recommended destinations on the landing page carousel
        $featuredDestinations = Destination::with(['category', 'translations'])
            ->where('status', 'published')
            ->recommended()
            ->take(5)
            ->get();

        // Show strictly 5 top recommended culture & arts items on the landing page carousel
        $cultureItems = CultureArt::with(['category', 'translations'])
            ->where('status', 'published')
            ->recommended()
            ->take(5)
            ->get();

        $topRatedDestination = $featuredDestinations->first();
        $topRatedCulture = $cultureItems->first();

        $totalDestinationsCount = Destination::where('status', 'published')->count();
        $totalCultureCount = CultureArt::where('status', 'published')->count();

        $latestArticles = Article::with(['category', 'translations', 'author'])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();

        $cultureVideo = $sections['culture_video'] ?? null;
        $videoMeta = \App\Support\VideoEmbed::parse($cultureVideo?->button_url ?: 'https://www.youtube.com/watch?v=BFS9n4B_2xA');

        return view('public.home', [
            'sections' => $sections,
            'featuredDestinations' => $featuredDestinations,
            'cultureItems' => $cultureItems,
            'topRatedDestination' => $topRatedDestination,
            'topRatedCulture' => $topRatedCulture,
            'totalDestinationsCount' => $totalDestinationsCount,
            'totalCultureCount' => $totalCultureCount,
            'latestArticles' => $latestArticles,
            'cultureVideo' => $cultureVideo,
            'videoMeta' => $videoMeta,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }
}
