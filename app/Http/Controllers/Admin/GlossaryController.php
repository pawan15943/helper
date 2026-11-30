<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GlossaryTerm;
use Illuminate\Http\Request;

/** Fixed official terms, so "मूल निवास प्रमाण पत्र" or "जन आधार" read the same on every service page. */
class GlossaryController extends Controller
{
    public function index()
    {
        return view('admin.glossary.index', ['items' => GlossaryTerm::orderBy('term_en')->get()]);
    }

    public function create()
    {
        return view('admin.glossary.form', ['item' => new GlossaryTerm()]);
    }

    public function store(Request $r)
    {
        GlossaryTerm::create($this->data($r));
        return redirect()->route('admin.glossary.index')->with('ok', 'Term added.');
    }

    public function edit(GlossaryTerm $term)
    {
        return view('admin.glossary.form', ['item' => $term]);
    }

    public function update(Request $r, GlossaryTerm $term)
    {
        $term->update($this->data($r, $term->id));
        return redirect()->route('admin.glossary.index')->with('ok', 'Term saved.');
    }

    public function destroy(GlossaryTerm $term)
    {
        $term->delete();
        return redirect()->route('admin.glossary.index')->with('ok', 'Term deleted.');
    }

    private function data(Request $r, ?int $id = null): array
    {
        return $r->validate([
            'term_en' => 'required|string|max:190|unique:glossary_terms,term_en'.($id ? ",$id" : ''),
            'term_hi' => 'required|string|max:190',
            'wrong_hi' => 'nullable|string|max:500',
            'note' => 'nullable|string|max:190',
        ]);
    }
}
