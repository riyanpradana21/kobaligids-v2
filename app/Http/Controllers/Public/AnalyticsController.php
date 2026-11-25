<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function track(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event_type' => 'required|in:whatsapp_click,page_view,map_interaction,search',
            'content_type' => 'nullable|string|max:60',
            'content_id' => 'nullable|integer',
            'url' => 'nullable|string|max:500',
        ]);

        AnalyticsEvent::track(
            $validated['event_type'],
            $validated['url'] ?? $request->headers->get('referer') ?? url('/'),
            $validated['content_type'] ?? null,
            $validated['content_id'] ?? null,
            ['locale' => app()->getLocale()]
        );

        return response()->json(['status' => 'ok']);
    }
}
