<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Media;
use App\Models\Page;
use App\Models\SeoMetadata;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function index(): Response
    {
        $pages = Page::orderBy('title')->get();

        return Inertia::render('Pages/Index', [
            'pages' => $pages,
        ]);
    }

    public function create(): Response
    {
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);

        return Inertia::render('Pages/Form', [
            'page' => null,
            'media' => $media,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'template' => 'required|string',
            'featured_image' => 'nullable|string',
            'content' => 'nullable|string',
            'meta_data' => 'nullable|array',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $page = Page::create($validated);

        SeoMetadata::updateOrCreate(
            ['model_type' => Page::class, 'model_id' => $page->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$page->title} | Kobaligids",
                'meta_description' => $validated['meta_description'] ?: Str::limit(strip_tags($page->content), 150),
                'canonical_url' => url("/{$page->slug}"),
                'og_title' => $page->title,
                'og_description' => Str::limit(strip_tags($page->content), 150),
                'og_image' => $page->featured_image,
                'schema_type' => 'WebPage',
            ]
        );

        AuditLog::log('created', 'Page', $page->id, ['title' => $page->title]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): Response
    {
        $page->load('seo');
        $media = Media::orderByDesc('id')->take(30)->get(['id', 'name', 'file_path']);

        return Inertia::render('Pages/Form', [
            'page' => $page,
            'media' => $media,
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:pages,slug,{$page->id}",
            'template' => 'required|string',
            'featured_image' => 'nullable|string',
            'content' => 'nullable|string',
            'meta_data' => 'nullable|array',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $page->update($validated);

        SeoMetadata::updateOrCreate(
            ['model_type' => Page::class, 'model_id' => $page->id, 'locale' => 'en'],
            [
                'meta_title' => $validated['meta_title'] ?: "{$page->title} | Kobaligids",
                'meta_description' => $validated['meta_description'] ?: Str::limit(strip_tags($page->content), 150),
                'canonical_url' => url("/{$page->slug}"),
                'og_title' => $page->title,
                'og_description' => Str::limit(strip_tags($page->content), 150),
                'og_image' => $page->featured_image,
                'schema_type' => 'WebPage',
            ]
        );

        AuditLog::log('updated', 'Page', $page->id, ['title' => $page->title]);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $title = $page->title;
        $page->delete();

        AuditLog::log('deleted', 'Page', null, ['title' => $title]);

        return redirect()->route('admin.pages.index')->with('success', "Page '{$title}' deleted.");
    }
}
