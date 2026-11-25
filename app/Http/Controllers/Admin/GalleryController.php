<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Gallery;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(): Response
    {
        $galleries = Gallery::withCount('media')->latest()->get();

        return Inertia::render('Galleries/Index', [
            'galleries' => $galleries,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:galleries,slug',
            'description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $gallery = Gallery::create($validated);
        AuditLog::log('created', 'Gallery', $gallery->id, ['title' => $gallery->title]);

        return back()->with('success', "Gallery '{$gallery->title}' created.");
    }

    public function edit(Gallery $gallery): Response
    {
        $gallery->load(['media' => fn($q) => $q->orderBy('gallery_media.sort_order')]);
        $availableMedia = Media::latest()->take(50)->get();

        return Inertia::render('Galleries/Form', [
            'gallery' => $gallery,
            'availableMedia' => $availableMedia,
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "nullable|string|max:255|unique:galleries,slug,{$gallery->id}",
            'description' => 'nullable|string',
            'media_items' => 'nullable|array',
            'media_items.*.id' => 'required|exists:media,id',
            'media_items.*.caption' => 'nullable|string',
            'media_items.*.sort_order' => 'nullable|integer',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $gallery->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
        ]);

        if (isset($validated['media_items'])) {
            $syncData = [];
            foreach ($validated['media_items'] as $idx => $m) {
                $syncData[$m['id']] = [
                    'sort_order' => $m['sort_order'] ?? $idx,
                    'caption' => $m['caption'] ?? null,
                ];
            }
            $gallery->media()->sync($syncData);
        }

        AuditLog::log('updated', 'Gallery', $gallery->id, ['title' => $gallery->title]);

        return redirect()->route('admin.galleries.index')->with('success', "Gallery '{$gallery->title}' updated.");
    }

    public function destroy(Gallery $gallery)
    {
        $title = $gallery->title;
        $id = $gallery->id;
        $gallery->delete();

        AuditLog::log('deleted', 'Gallery', $id, ['title' => $title]);

        return back()->with('success', "Gallery '{$title}' deleted.");
    }
}
