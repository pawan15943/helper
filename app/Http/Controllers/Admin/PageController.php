<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private const RESERVED = ['admin', 'visit', 'sitemap', 'robots', 'up', 'services', 'hi', 'feedback'];

    public function index()
    {
        return view('admin.pages.index', ['items' => Page::orderBy('title_en')->get()]);
    }

    public function create()
    {
        return view('admin.pages.form', ['item' => new Page(['is_active' => true])]);
    }

    public function store(Request $r)
    {
        Page::create($this->data($r));
        return redirect()->route('admin.pages.index')->with('ok', 'Page created.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', ['item' => $page]);
    }

    public function update(Request $r, Page $page)
    {
        $page->update($this->data($r, $page->id));
        return back()->with('ok', 'Page saved.');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('ok', 'Page deleted.');
    }

    private function data(Request $r, ?int $id = null): array
    {
        $d = $r->validate([
            'slug' => ['required', 'alpha_dash', 'not_in:'.implode(',', self::RESERVED), 'unique:pages,slug'.($id ? ",$id" : ''), 'unique:tools,slug'],
            'title_en' => 'required|string|max:150', 'title_hi' => 'nullable|string|max:150',
            'body_en' => 'nullable|string', 'body_hi' => 'nullable|string',
            'meta_desc_en' => 'nullable|string|max:500', 'meta_desc_hi' => 'nullable|string|max:500',
        ]);
        $d['is_active'] = $r->boolean('is_active');
        return $d;
    }
}
