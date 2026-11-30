<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

/** Groups on the e-Mitra services list (Certificates, Identity, Social welfare …). */
class ServiceCategoryController extends Controller
{
    public function index()
    {
        return view('admin.service-categories.index', ['items' => ServiceCategory::withCount('services')->orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.service-categories.form', ['item' => new ServiceCategory(['is_active' => true, 'icon' => 'folder', 'color' => '#0a84ff'])]);
    }

    public function store(Request $r)
    {
        $c = new ServiceCategory($this->data($r) + ['sort' => (int) ServiceCategory::max('sort') + 1]);
        $this->banner($r, $c);
        $c->save();
        return redirect()->route('admin.service-categories.index')->with('ok', 'Category created.');
    }

    public function edit(ServiceCategory $category)
    {
        return view('admin.service-categories.form', ['item' => $category]);
    }

    public function update(Request $r, ServiceCategory $category)
    {
        $category->fill($this->data($r, $category->id));
        $this->banner($r, $category);
        $category->save();
        return redirect()->route('admin.service-categories.index')->with('ok', 'Category saved.');
    }

    public function destroy(ServiceCategory $category)
    {
        $this->deleteUpload($category->banner);
        $category->delete(); // its services stay, under "Other services"
        return redirect()->route('admin.service-categories.index')->with('ok', 'Category deleted. Its services moved to “Other services”.');
    }

    private function data(Request $r, ?int $id = null): array
    {
        $d = $r->validate([
            'slug' => 'required|alpha_dash|max:100|unique:service_categories,slug'.($id ? ",$id" : ''),
            'name_en' => 'required|string|max:150', 'name_hi' => 'nullable|string|max:150',
            'desc_en' => 'nullable|string|max:300', 'desc_hi' => 'nullable|string|max:300',
            'art' => 'nullable|in:'.implode(',', array_keys(ServiceCategory::ARTS)),
            'banner_file' => 'nullable|file|max:1024|mimes:jpg,jpeg,png,webp',
            'icon' => 'required|string|max:40', 'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);
        $d['is_active'] = $r->boolean('is_active');
        unset($d['art'], $d['banner_file']);
        return $d;
    }

    /** Banner: an uploaded photo (public/uploads, PHP is off there) wins; otherwise the chosen built-in illustration. */
    private function banner(Request $r, ServiceCategory $c): void
    {
        if ($file = $r->file('banner_file')) {
            $this->deleteUpload($c->banner);
            $name = 'svc-cat-'.now()->format('YmdHis').'-'.substr(md5((string) mt_rand()), 0, 6).'.'.strtolower($file->getClientOriginalExtension());
            $file->move(public_path('uploads'), $name);
            $c->banner = 'uploads/'.$name;
        } elseif ($r->filled('art') && ($r->boolean('remove_photo') || !$c->bannerIsPhoto())) {
            $this->deleteUpload($c->banner);
            $c->banner = $r->input('art');
        }
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
