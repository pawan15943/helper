<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\ServiceCategory;
use App\Models\Tool;
use Illuminate\Http\Request;

/** Small AJAX helpers used by the admin lists: live/hidden switch and drag-to-reorder. */
class QuickController extends Controller
{
    private function model(string $kind): string
    {
        return ['tool' => Tool::class, 'category' => Category::class, 'page' => Page::class, 'menu' => MenuItem::class, 'svc-category' => ServiceCategory::class][$kind] ?? abort(404);
    }

    public function toggle(string $kind, int $id)
    {
        $m = $this->model($kind)::findOrFail($id);
        $m->is_active = !$m->is_active;
        $m->save();
        return response()->json(['active' => (bool) $m->is_active]);
    }

    public function reorder(Request $r, string $kind)
    {
        abort_if($kind === 'page', 404); // pages have no order
        $ids = $r->validate(['ids' => 'required|array|max:500', 'ids.*' => 'integer'])['ids'];
        $class = $this->model($kind);
        foreach (array_values($ids) as $i => $id) {
            $class::whereKey($id)->update(['sort' => $i + 1]);
        }
        return response()->json(['ok' => true]);
    }
}
