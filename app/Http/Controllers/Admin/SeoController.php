<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SeoMetadata;
use App\Models\SeoRedirect;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SeoController extends Controller
{
    public function index(): Response
    {
        $redirects = SeoRedirect::latest()->get();
        $metadataCount = SeoMetadata::count();

        return Inertia::render('Seo/Index', [
            'redirects' => $redirects,
            'metadataCount' => $metadataCount,
        ]);
    }

    public function storeRedirect(Request $request)
    {
        $validated = $request->validate([
            'source_url' => 'required|string|max:255|unique:seo_redirects,source_url',
            'target_url' => 'required|string|max:255',
            'status_code' => 'required|in:301,302',
            'is_active' => 'boolean',
        ]);

        $redirect = SeoRedirect::create($validated);
        AuditLog::log('created', 'SeoRedirect', $redirect->id, ['source_url' => $redirect->source_url]);

        return back()->with('success', 'SEO redirect created.');
    }

    public function destroyRedirect(SeoRedirect $seoRedirect)
    {
        $source = $seoRedirect->source_url;
        $seoRedirect->delete();
        AuditLog::log('deleted', 'SeoRedirect', $seoRedirect->id, ['source_url' => $source]);

        return back()->with('success', 'SEO redirect removed.');
    }
}
