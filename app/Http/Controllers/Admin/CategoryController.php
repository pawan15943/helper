<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['items' => Category::orderBy('sort')->withCount('tools')->get()]);
    }

    public function create()
    {
        return view('admin.categories.form', ['item' => new Category(['color' => '#0a84ff', 'is_active' => true, 'sort' => 99])]);
    }

    public function store(Request $r)
    {
        Category::create($this->data($r));
        return redirect()->route('admin.categories.index')->with('ok', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', ['item' => $category]);
    }

    public function update(Request $r, Category $category)
    {
        $category->update($this->data($r, $category->id));
        return redirect()->route('admin.categories.index')->with('ok', 'Category saved.');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // tools stay, just without a category
        return back()->with('ok', 'Category deleted.');
    }

    private function data(Request $r, ?int $id = null): array
    {
        $d = $r->validate([
            'slug' => 'required|alpha_dash|unique:categories,slug'.($id ? ",$id" : ''),
            'name_en' => 'required|string|max:100', 'name_hi' => 'nullable|string|max:100',
            'emoji' => 'nullable|string|max:16', 'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort' => 'nullable|integer|min:0',
        ]);
        $d['sort'] = $d['sort'] ?? 0;
        $d['is_active'] = $r->boolean('is_active');
        return $d;
    }
}
