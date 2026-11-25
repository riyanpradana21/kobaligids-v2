<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomepageSectionController extends Controller
{
    public function index(): Response
    {
        $sections = HomepageSection::orderBy('sort_order')->get();

        return Inertia::render('HomepageSections/Index', [
            'sections' => $sections,
        ]);
    }

    public function update(Request $request, HomepageSection $homepageSection)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'image_url' => 'nullable|string',
            'settings' => 'nullable|array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $homepageSection->update($validated);
        AuditLog::log('updated', 'HomepageSection', $homepageSection->id, ['section_key' => $homepageSection->section_key]);

        return back()->with('success', "Homepage section '{$homepageSection->title}' updated.");
    }

    public function toggle(HomepageSection $homepageSection)
    {
        $homepageSection->update(['is_active' => !$homepageSection->is_active]);
        $status = $homepageSection->is_active ? 'activated' : 'deactivated';

        AuditLog::log('toggled', 'HomepageSection', $homepageSection->id, ['is_active' => $homepageSection->is_active]);

        return back()->with('success', "Section {$status}.");
    }
}
