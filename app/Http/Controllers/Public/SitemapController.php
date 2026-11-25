<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CultureArt;
use App\Models\Destination;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $destinations = Destination::where('status', 'published')->get(['slug', 'updated_at']);
        $culture = CultureArt::where('status', 'published')->get(['slug', 'updated_at']);
        $articles = Article::where('status', 'published')->get(['slug', 'updated_at']);
        $pages = Page::where('is_active', true)->get(['slug', 'updated_at']);

        $xml = view('public.sitemap', compact('destinations', 'culture', 'articles', 'pages'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/*\n\nSitemap: {$sitemapUrl}\n";

        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
