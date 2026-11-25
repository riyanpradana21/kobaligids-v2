<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\Language;
use App\Models\Menu;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class BasePublicController extends Controller
{
    protected array $settings = [];

    public function __construct()
    {
        $this->settings = WebsiteSetting::allGrouped();

        $headerMenu = Menu::where('location', 'header')->where('is_active', true)->with('items')->first();
        $footerMenu = Menu::where('location', 'footer')->where('is_active', true)->with('items')->first();
        $languages = Language::where('is_active', true)->orderByDesc('is_default')->get();

        View::share([
            'siteSettings' => $this->settings,
            'headerMenu' => $headerMenu,
            'footerMenu' => $footerMenu,
            'activeLanguages' => $languages,
            'currentLocale' => app()->getLocale(),
        ]);
    }

    protected function whatsappUrl(?string $customMessage = null): string
    {
        $rawNumber = $this->settings['contact']['whatsapp_number']
            ?? $this->settings['general']['whatsapp_number']
            ?? '6281234567890';

        $cleanNumber = preg_replace('/[^0-9]/', '', $rawNumber);
        $defaultMsg = $this->settings['contact']['whatsapp_default_message']
            ?? 'Hello Kobaligids, I would like to inquire about exploring Bali with a local guide.';

        $message = urlencode($customMessage ?: $defaultMsg);

        return "https://wa.me/{$cleanNumber}?text={$message}";
    }

    protected function trackPageView(Request $request, ?string $contentType = null, ?int $contentId = null): void
    {
        try {
            AnalyticsEvent::track('page_view', $request->fullUrl(), $contentType, $contentId, [
                'locale' => app()->getLocale(),
            ]);
        } catch (\Throwable $e) {
            // Silently ignore analytics failures on public requests
        }
    }
}
