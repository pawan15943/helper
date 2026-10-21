<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings', ['groups' => Setting::orderBy('sort')->get()->groupBy('group')]);
    }

    public function update(Request $r)
    {
        $r->validate(['s' => 'required|array', 'img' => 'array', 'img.*' => 'file|max:500|mimes:png,svg,webp']);
        foreach ((array) $r->file('img', []) as $key => $file) {
            if (strtolower($file->getClientOriginalExtension()) === 'svg' && !$this->safeSvg((string) file_get_contents($file->getRealPath()))) {
                throw ValidationException::withMessages(["img.{$key}" => 'This SVG has scripts or links in it. Save it again as a plain SVG, or use PNG / WebP.']);
            }
        }
        foreach (Setting::all() as $row) {
            if ($row->type === 'image') {
                $this->saveImage($r, $row);
                continue;
            }
            if (!$r->has("s.{$row->key}")) continue; // not on the form → leave it as it is
            $v = $r->input("s.{$row->key}", []);
            $row->update([
                'value_en' => isset($v['en']) && $v['en'] !== '' ? $v['en'] : null,
                'value_hi' => isset($v['hi']) && $v['hi'] !== '' ? $v['hi'] : null,
            ]);
        }
        return back()->with('ok', 'Settings saved.');
    }

    /** Logo and other images go to public/uploads (PHP is switched off there). */
    private function saveImage(Request $r, Setting $row): void
    {
        $file = $r->file("img.{$row->key}");
        $remove = $r->boolean("remove.{$row->key}");
        if (!$file && !$remove) return;

        $this->deleteUpload($row->value_en);
        $path = null;
        if ($file) {
            $name = $row->key.'-'.now()->format('YmdHis').'.'.strtolower($file->getClientOriginalExtension());
            $file->move(public_path('uploads'), $name);
            $path = 'uploads/'.$name;
        }
        $row->update(['value_en' => $path, 'value_hi' => null]);
    }

    private function safeSvg(string $svg): bool
    {
        return !preg_match('/<script|<foreignObject|\son[a-z]+\s*=|javascript:|<!ENTITY|xlink:href\s*=\s*["\'](?!#)|href\s*=\s*["\'](?!#)/i', $svg);
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
