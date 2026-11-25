<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Tag::withCount('articles')->orderByDesc('articles_count');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->input('search')}%");
        }

        $tags = $query->paginate(20)->withQueryString();

        return Inertia::render('Tags/Index', [
            'tags' => $tags,
            'filters' => $request->only('search'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:tags,slug',
            'description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $tag = Tag::create($validated);
        AuditLog::log('created', 'Tag', $tag->id, ['name' => $tag->name]);

        return redirect()->back()->with('success', 'Tag created successfully.');
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => "required|string|max:100|unique:tags,slug,{$tag->id}",
            'description' => 'nullable|string',
        ]);

        $tag->update($validated);
        AuditLog::log('updated', 'Tag', $tag->id, ['name' => $tag->name]);

        return redirect()->back()->with('success', 'Tag updated successfully.');
    }

    public function destroy(Tag $tag)
    {
        $name = $tag->name;
        $tag->delete();
        AuditLog::log('deleted', 'Tag', null, ['name' => $name]);

        return redirect()->back()->with('success', "Tag '{$name}' deleted.");
    }
}
