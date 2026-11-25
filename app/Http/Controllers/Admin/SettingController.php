<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Language;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(): Response
    {
        $settings = WebsiteSetting::orderBy('group')->orderBy('key')->get()->groupBy('group');
        $languages = Language::orderByDesc('is_default')->orderBy('name')->get();

        return Inertia::render('Settings/Index', [
            'settings' => $settings,
            'languages' => $languages,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable|string',
            'settings.*.group' => 'nullable|string',
            'settings.*.type' => 'nullable|string',
        ]);

        foreach ($validated['settings'] as $item) {
            WebsiteSetting::set(
                $item['key'],
                $item['value'] ?? '',
                $item['group'] ?? 'general',
                $item['type'] ?? 'text'
            );
        }

        AuditLog::log('updated', 'WebsiteSetting', null, ['keys' => collect($validated['settings'])->pluck('key')->toArray()]);

        return back()->with('success', 'Website configuration updated successfully.');
    }

    public function toggleLanguage(Language $language)
    {
        if ($language->is_default) {
            return back()->with('error', 'Cannot deactivate the default language.');
        }

        $language->update(['is_active' => !$language->is_active]);
        AuditLog::log('toggled', 'Language', $language->id, ['code' => $language->code, 'is_active' => $language->is_active]);

        return back()->with('success', "Language '{$language->name}' updated.");
    }
}
