<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MediaController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Media::orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('file_name', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mime_type')) {
            $query->where('mime_type', 'like', "%{$request->input('mime_type')}%");
        }

        $media = $query->paginate(24)->withQueryString();

        return Inertia::render('Media/Index', [
            'media' => $media,
            'filters' => $request->only(['search', 'mime_type']),
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,webp,svg,pdf|max:10240', // 10MB max
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::slug($originalName) . '-' . time() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('uploads', $safeName, 'public');

        $dimensions = null;
        if (str_starts_with($file->getMimeType(), 'image/')) {
            $imageInfo = @getimagesize($file->getRealPath());
            if ($imageInfo) {
                $dimensions = ['width' => $imageInfo[0], 'height' => $imageInfo[1]];
            }
        }

        $media = Media::create([
            'name' => $originalName,
            'file_name' => $safeName,
            'file_path' => '/storage/' . $path,
            'disk' => 'public',
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'width' => $dimensions['width'] ?? null,
            'height' => $dimensions['height'] ?? null,
            'alt_text' => $request->input('alt_text') ?: $originalName,
            'caption' => $request->input('caption'),
            'folder' => 'uploads',
        ]);

        AuditLog::log('uploaded', 'Media', $media->id, ['file_name' => $safeName]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'media' => $media]);
        }

        return redirect()->back()->with('success', 'Media uploaded successfully.');
    }

    public function update(Request $request, Media $medium)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
        ]);

        $medium->update($validated);
        AuditLog::log('updated', 'Media', $medium->id, ['name' => $medium->name]);

        return redirect()->back()->with('success', 'Media details updated.');
    }

    public function destroy(Media $medium)
    {
        $name = $medium->name;
        $path = $medium->file_path;

        if (str_starts_with($path, '/storage/uploads/')) {
            $relative = str_replace('/storage/', '', $path);
            Storage::disk('public')->delete($relative);
        }

        $medium->delete();
        AuditLog::log('deleted', 'Media', null, ['name' => $name]);

        return redirect()->back()->with('success', "Media '{$name}' deleted.");
    }
}
