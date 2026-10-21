<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public const LOCATIONS = ['header' => 'Header menu', 'footer' => 'Footer links', 'tabbar' => 'Phone bottom bar'];

    public function index()
    {
        $trees = [];
        foreach (self::LOCATIONS as $loc => $label) {
            $trees[$loc] = MenuItem::with(['children' => fn ($q) => $q->orderBy('sort')->orderBy('id')])
                ->where('location', $loc)->whereNull('parent_id')->orderBy('sort')->orderBy('id')->get();
        }
        return view('admin.menus.index', ['trees' => $trees, 'locations' => self::LOCATIONS,
            'item' => new MenuItem(['location' => request('location', 'header'), 'is_active' => true, 'type' => 'link', 'sort' => 99]),
            'parents' => $this->parents()]);
    }

    public function store(Request $r)
    {
        MenuItem::create($this->data($r));
        return redirect()->route('admin.menus.index')->with('ok', 'Menu item added.');
    }

    public function edit(MenuItem $menu)
    {
        return view('admin.menus.edit', ['item' => $menu, 'locations' => self::LOCATIONS, 'parents' => $this->parents($menu->id)]);
    }

    public function update(Request $r, MenuItem $menu)
    {
        $menu->update($this->data($r, $menu->id));
        return redirect()->route('admin.menus.index')->with('ok', 'Menu item saved.');
    }

    public function destroy(MenuItem $menu)
    {
        $menu->delete();
        return back()->with('ok', 'Menu item deleted.');
    }

    private function parents(?int $except = null)
    {
        return MenuItem::whereNull('parent_id')->where('location', 'header')
            ->when($except, fn ($q) => $q->where('id', '!=', $except))->orderBy('sort')->get();
    }

    private function data(Request $r, ?int $id = null): array
    {
        $d = $r->validate([
            'location' => 'required|in:'.implode(',', array_keys(self::LOCATIONS)),
            'parent_id' => 'nullable|exists:menu_items,id',
            'type' => 'required|in:link,tools,dropdown',
            'label_en' => 'required|string|max:100', 'label_hi' => 'nullable|string|max:100',
            'url' => 'nullable|string|max:500',
            'sub_en' => 'nullable|string|max:150', 'sub_hi' => 'nullable|string|max:150',
            'icon' => 'nullable|string|max:40', 'sort' => 'nullable|integer|min:0',
        ]);
        if ($id && (int) ($d['parent_id'] ?? 0) === $id) $d['parent_id'] = null;
        if (!empty($d['parent_id'])) { $d['location'] = 'header'; $d['type'] = 'link'; }
        $d['sort'] = $d['sort'] ?? 0;
        $d['is_active'] = $r->boolean('is_active');
        $d['new_tab'] = $r->boolean('new_tab');
        return $d;
    }
}
