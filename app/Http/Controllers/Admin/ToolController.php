<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        return view('admin.tools.index', ['items' => Tool::with('category')->orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.tools.form', $this->formData(new Tool(['is_active' => true, 'icon' => 'wrench', 'sort' => 99])));
    }

    public function store(Request $r)
    {
        $tool = Tool::create($this->data($r));
        return redirect()->route('admin.tools.edit', $tool)->with('ok', 'Tool created.');
    }

    public function edit(Tool $tool)
    {
        return view('admin.tools.form', $this->formData($tool));
    }

    public function update(Request $r, Tool $tool)
    {
        $tool->update($this->data($r, $tool->id));
        return back()->with('ok', 'Tool saved.');
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();
        return redirect()->route('admin.tools.index')->with('ok', 'Tool deleted.');
    }

    private function formData(Tool $tool): array
    {
        $views = collect(glob(resource_path('views/tools/*.blade.php')))
            ->map(fn ($f) => basename($f, '.blade.php'))->sort()->values();
        return ['item' => $tool, 'categories' => Category::orderBy('sort')->get(), 'views' => $views];
    }

    private function data(Request $r, ?int $id = null): array
    {
        $d = $r->validate([
            'slug' => 'required|alpha_dash|not_in:admin,visit,sitemap,robots,up,services,hi,feedback|unique:tools,slug'.($id ? ",$id" : ''),
            'category_id' => 'nullable|exists:categories,id',
            'view' => 'nullable|string|max:100',
            'name_en' => 'required|string|max:150', 'name_hi' => 'nullable|string|max:150',
            'menu_sub_en' => 'nullable|string|max:150', 'menu_sub_hi' => 'nullable|string|max:150',
            'desc_en' => 'nullable|string|max:255', 'desc_hi' => 'nullable|string|max:255',
            'tile_title_en' => 'nullable|string|max:100', 'tile_title_hi' => 'nullable|string|max:100',
            'tile_desc_en' => 'nullable|string|max:255', 'tile_desc_hi' => 'nullable|string|max:255',
            'badge_en' => 'nullable|string|max:40', 'badge_hi' => 'nullable|string|max:40',
            'icon' => 'required|string|max:40',
            'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'search_keywords' => 'nullable|string|max:500',
            'meta_title_en' => 'nullable|string|max:255', 'meta_title_hi' => 'nullable|string|max:255',
            'meta_desc_en' => 'nullable|string|max:1000', 'meta_desc_hi' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:2000', 'og_image' => 'nullable|string|max:500',
            'schema_json' => ['nullable', 'string', function ($attr, $v, $fail) {
                if ($v !== null && trim($v) !== '' && !is_array(json_decode($v, true))) $fail('Schema must be valid JSON (a list of objects).');
            }],
            'tips_en' => 'nullable|string|max:3000', 'tips_hi' => 'nullable|string|max:3000',
            'about_en' => 'nullable|string', 'about_hi' => 'nullable|string',
            'featured_sort' => 'nullable|integer|min:0', 'sort' => 'nullable|integer|min:0',
        ]);
        if (!empty($d['view']) && !view()->exists('tools.'.$d['view'])) $d['view'] = null;
        $d['featured_sort'] = $d['featured_sort'] ?? 0;
        $d['sort'] = $d['sort'] ?? 0;
        $d['is_active'] = $r->boolean('is_active');
        $d['is_featured'] = $r->boolean('is_featured');
        return $d;
    }
}
