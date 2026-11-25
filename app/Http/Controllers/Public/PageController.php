<?php

namespace App\Http\Controllers\Public;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends BasePublicController
{
    public function about(Request $request): View
    {
        $this->trackPageView($request, 'Page', null);
        $page = Page::with(['translations', 'seo'])->where('slug', 'about')->where('is_active', true)->first();

        return view('public.pages.about', [
            'page' => $page,
            'whatsappUrl' => $this->whatsappUrl('Hello Kobaligids, I would like to know more about your Bali guiding services.'),
        ]);
    }

    public function contact(Request $request): View
    {
        $this->trackPageView($request, 'Page', null);
        $page = Page::with(['translations', 'seo'])->where('slug', 'contact')->where('is_active', true)->first();

        return view('public.pages.contact', [
            'page' => $page,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $page = Page::with(['translations', 'seo'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $this->trackPageView($request, 'Page', $page->id);

        return view('public.pages.show', [
            'page' => $page,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }
}
