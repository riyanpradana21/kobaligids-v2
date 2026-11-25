<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\CultureArt;
use App\Models\Destination;
use App\Models\Media;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard with real-time analytics
     */
    public function index(): Response
    {
        $totalDestinations = Destination::count();
        $totalCulture = CultureArt::count();
        $totalArticles = Article::count();
        $totalMedia = Media::count();

        $publishedCount = Destination::where('status', 'published')->count()
            + CultureArt::where('status', 'published')->count()
            + Article::where('status', 'published')->count();

        $draftCount = Destination::where('status', 'draft')->count()
            + CultureArt::where('status', 'draft')->count()
            + Article::where('status', 'draft')->count();

        $totalPageViews = AnalyticsEvent::where('event_type', 'page_view')->count();
        $totalWhatsAppClicks = AnalyticsEvent::where('event_type', 'whatsapp_click')->count();

        // Popular destinations
        $popularDestinations = Destination::orderByDesc('view_count')
            ->take(5)
            ->get(['id', 'name', 'slug', 'region', 'featured_image', 'view_count']);

        // Recent Audit Activity Logs
        $recentActivity = AuditLog::with('admin')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        // Recent Content Updates
        $recentDestinations = Destination::orderByDesc('updated_at')
            ->take(4)
            ->get(['id', 'name', 'status', 'updated_at'])
            ->map(fn ($item) => [
                'id' => $item->id,
                'title' => $item->name,
                'type' => 'Destination',
                'status' => $item->status,
                'updated_at' => $item->updated_at->diffForHumans(),
            ]);

        $recentCulture = CultureArt::orderByDesc('updated_at')
            ->take(4)
            ->get(['id', 'title', 'status', 'updated_at'])
            ->map(fn ($item) => [
                'id' => $item->id,
                'title' => $item->title,
                'type' => 'Culture & Art',
                'status' => $item->status,
                'updated_at' => $item->updated_at->diffForHumans(),
            ]);

        $recentArticles = Article::orderByDesc('updated_at')
            ->take(4)
            ->get(['id', 'title', 'status', 'updated_at'])
            ->map(fn ($item) => [
                'id' => $item->id,
                'title' => $item->title,
                'type' => 'Article',
                'status' => $item->status,
                'updated_at' => $item->updated_at->diffForHumans(),
            ]);

        $recentContentUpdates = collect([...$recentDestinations, ...$recentCulture, ...$recentArticles])
            ->take(6);

        // WhatsApp Click Stats grouped by content type
        $whatsappClicksByContent = AnalyticsEvent::where('event_type', 'whatsapp_click')
            ->selectRaw('content_type, count(*) as count')
            ->groupBy('content_type')
            ->get()
            ->pluck('count', 'content_type');

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_destinations' => $totalDestinations,
                'total_culture' => $totalCulture,
                'total_articles' => $totalArticles,
                'total_media' => $totalMedia,
                'published_content' => $publishedCount,
                'draft_content' => $draftCount,
                'total_page_views' => $totalPageViews,
                'whatsapp_clicks' => $totalWhatsAppClicks,
            ],
            'popular_destinations' => $popularDestinations,
            'recent_activity' => $recentActivity,
            'recent_content_updates' => $recentContentUpdates,
            'whatsapp_clicks_by_content' => $whatsappClicksByContent,
        ]);
    }
}
