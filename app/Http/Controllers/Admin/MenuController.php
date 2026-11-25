<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        $menus = Menu::with(['items'])->get();

        return Inertia::render('Menus/Index', [
            'menus' => $menus,
        ]);
    }

    public function storeItem(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'integer',
        ]);

        $validated['menu_id'] = $menu->id;
        $item = MenuItem::create($validated);

        AuditLog::log('created', 'MenuItem', $item->id, ['title' => $item->title, 'menu' => $menu->name]);

        return redirect()->back()->with('success', 'Menu item added successfully.');
    }

    public function updateItem(Request $request, MenuItem $item)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $item->update($validated);
        AuditLog::log('updated', 'MenuItem', $item->id, ['title' => $item->title]);

        return redirect()->back()->with('success', 'Menu item updated.');
    }

    public function destroyItem(MenuItem $item)
    {
        $title = $item->title;
        $item->delete();
        AuditLog::log('deleted', 'MenuItem', null, ['title' => $title]);

        return redirect()->back()->with('success', "Menu item '{$title}' removed.");
    }
}
