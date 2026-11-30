<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceSection;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/** e-Mitra services: bilingual content side by side, review ticks, FAQ answers and official videos. */
class ServiceController extends Controller
{
    public function index(Request $r)
    {
        $items = Service::with('category')->withCount(['questions as open_questions' => fn ($q) => $q->where('status', 'new')])
            ->when($r->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name_en', 'like', '%'.$r->query('q').'%')
                ->orWhere('name_hi', 'like', '%'.$r->query('q').'%')->orWhere('slug', 'like', '%'.$r->query('q').'%')))
            ->when(in_array($r->query('status'), Service::STATUSES, true), fn ($q) => $q->where('status', $r->query('status')))
            ->when($r->query('status') === 'review', fn ($q) => $q->where(fn ($w) => $w->where('en_reviewed', false)->orWhere('hi_reviewed', false)))
            ->when($r->filled('category'), fn ($q) => $q->where('service_category_id', $r->query('category')))
            ->orderBy('sort')->orderBy('name_en')->get();
        $counts = [
            'all' => Service::count(),
            'published' => Service::where('status', 'published')->count(),
            'draft' => Service::where('status', 'draft')->count(),
            'review' => Service::where(fn ($w) => $w->where('en_reviewed', false)->orWhere('hi_reviewed', false))->count(),
        ];
        return view('admin.services.index', ['items' => $items, 'counts' => $counts, 'categories' => ServiceCategory::orderBy('sort')->get()]);
    }

    public function create()
    {
        return view('admin.services.form', ['item' => new Service(['status' => 'draft', 'hi_origin' => 'manual']), 'categories' => ServiceCategory::orderBy('sort')->get()]);
    }

    public function store(Request $r)
    {
        $s = new Service();
        $this->fill($r, $s);
        $s->save();
        $this->syncSections($r, $s);
        return redirect()->route('admin.services.edit', $s)->with('ok', 'Service created.');
    }

    public function edit(Service $service)
    {
        $service->load(['sections', 'answers', 'videos', 'questions' => fn ($q) => $q->where('status', 'new')]);
        return view('admin.services.form', ['item' => $service, 'categories' => ServiceCategory::orderBy('sort')->get(), 'issues' => $service->glossaryIssues()]);
    }

    public function update(Request $r, Service $service)
    {
        $this->fill($r, $service);
        $service->save();
        // a changed section on a live page also moves the public "Last updated" date (unless unticked)
        if ($this->syncSections($r, $service) && $service->isPublished() && $r->boolean('bump_date', true)) {
            $service->forceFill(['content_updated_at' => now()])->save();
        }
        return back()->with('ok', $service->isPublished() ? 'Saved. The page is live.' : 'Saved as draft.');
    }

    /** Publish / unpublish from the list in one click. Publishing asks the person to confirm both languages are checked. */
    public function status(Request $r, Service $service)
    {
        $r->validate(['status' => 'required|in:'.implode(',', Service::STATUSES)]);
        if ($r->input('status') === 'published') {
            $wasLive = $service->isPublished();
            $this->confirmChecked($r, $service);
            if (!$wasLive || !$service->content_updated_at) $service->content_updated_at = now();
            $service->save();
            return back()->with('ok', '“'.$service->name_en.'” is live now.');
        }
        $service->forceFill(['status' => 'draft'])->save();
        return back()->with('ok', '“'.$service->name_en.'” is a draft again (hidden from visitors).');
    }

    /** The person pressed Publish and confirmed that English and Hindi were checked against the official source. */
    private function confirmChecked(Request $r, Service $s): void
    {
        $s->status = 'published';
        $r->merge(['en_reviewed' => 1, 'hi_reviewed' => 1]);
        $s->en_reviewed = $s->hi_reviewed = true;
        if (!$s->reviewed_at || $s->isDirty(['en_reviewed', 'hi_reviewed'])) { $s->reviewed_by = $r->user()->id; $s->reviewed_at = now(); }
        if ($s->hi_origin === 'ai_draft') $s->hi_origin = 'manual';
    }

    public function destroy(Service $service)
    {
        foreach ($service->sections as $sec) $this->deleteUpload($sec->image);
        $service->delete();
        return redirect()->route('admin.services.index')->with('ok', 'Service deleted.');
    }

    private function fill(Request $r, Service $s): void
    {
        $d = $r->validate([
            'slug' => ['required', 'max:100', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', 'not_in:search', 'unique:services,slug'.($s->exists ? ','.$s->id : '')],
            'service_category_id' => 'nullable|exists:service_categories,id',
            'name_en' => 'required|string|max:190', 'name_hi' => 'nullable|string|max:190',
            'aliases' => 'nullable|string|max:500',
            'summary_en' => 'nullable|string|max:2000', 'summary_hi' => 'nullable|string|max:2000',
            'steps_en' => 'nullable|string', 'steps_hi' => 'nullable|string',
            'documents_en' => 'nullable|string', 'documents_hi' => 'nullable|string',
            'fees_en' => 'nullable|string|max:2000', 'fees_hi' => 'nullable|string|max:2000',
            'time_en' => 'nullable|string|max:500', 'time_hi' => 'nullable|string|max:500',
            'notes_en' => 'nullable|string', 'notes_hi' => 'nullable|string',
            'official_url' => 'nullable|url:http,https|max:500', 'source_name' => 'nullable|string|max:190',
            'meta_desc_en' => 'nullable|string|max:500', 'meta_desc_hi' => 'nullable|string|max:500',
            'hi_origin' => 'required|in:'.implode(',', array_keys(Service::HI_ORIGINS)),
            'status' => 'required|in:'.implode(',', Service::STATUSES),
            'sort' => 'nullable|integer|min:0',
            'sections' => 'nullable|array|max:40',
            'sections.*.id' => 'nullable|integer',
            'sections.*.type' => 'required|in:'.implode(',', array_keys(ServiceSection::TYPES)),
            'sections.*.title_en' => 'nullable|string|max:190', 'sections.*.title_hi' => 'nullable|string|max:190',
            'sections.*.body_en' => 'nullable|string|max:20000', 'sections.*.body_hi' => 'nullable|string|max:20000',
            'sections.*.group_en' => 'nullable|string|max:120', 'sections.*.group_hi' => 'nullable|string|max:120',
            'sections.*.caption_en' => 'nullable|string|max:190', 'sections.*.caption_hi' => 'nullable|string|max:190',
            'sections.*.image_file' => 'nullable|file|max:1024|mimes:jpg,jpeg,png,webp',
        ], ['slug.regex' => 'URL slug: small English letters, numbers and dashes only (e.g. aay-praman-patra).',
            'sections.*.image_file.max' => 'A section image can be up to 1 MB.', 'sections.*.image_file.mimes' => 'Section images: JPG, PNG or WebP.']);
        unset($d['sections']);

        $wasLive = $s->exists && $s->getOriginal('status') === 'published';
        $s->fill($d);
        if ($r->boolean('publish_now')) $this->confirmChecked($r, $s);   // the "Publish" button in the save bar
        $s->sort = (int) ($d['sort'] ?? 0);
        $s->en_reviewed = $r->boolean('en_reviewed');
        $s->hi_reviewed = $r->boolean('hi_reviewed');
        if ($s->en_reviewed && $s->hi_reviewed && ($s->isDirty(['en_reviewed', 'hi_reviewed']) || !$s->reviewed_at)) {
            $s->reviewed_by = $r->user()->id;
            $s->reviewed_at = now();
        }

        // going live needs both languages checked by a person (AI or copied text is never published unchecked)
        if ($s->isPublished() && !$s->reviewed()) {
            throw ValidationException::withMessages(['status' => 'To publish, tick “English checked” and “Hindi checked” first.']);
        }
        if ($s->isPublished() && $s->hi_origin === 'ai_draft') {
            throw ValidationException::withMessages(['hi_origin' => 'The Hindi is still marked “AI draft”. Change it to “Written by our team” or “Official Hindi text” after checking it.']);
        }

        // the public "Last updated" date moves when the content of a live page changes (untick for a typo fix)
        $changed = $s->isDirty(Service::CONTENT);
        if ($s->isPublished() && (!$s->content_updated_at || (!$wasLive) || ($changed && $r->boolean('bump_date', true)))) {
            $s->content_updated_at = now();
        }
    }

    /**
     * Save the page sections from the form, in the order they were sent. Returns true when anything changed.
     * Sections missing from the form are deleted (with their image).
     */
    private function syncSections(Request $r, Service $s): bool
    {
        $byKey = (array) $r->file('sections', []);
        $existing = $s->sections()->get()->keyBy('id');
        $keep = [];
        $changed = false;
        $i = 0;
        foreach ((array) $r->input('sections', []) as $key => $row) {
            $data = [
                'type' => $row['type'] ?? 'text',
                'title_en' => $row['title_en'] ?? null, 'title_hi' => $row['title_hi'] ?? null,
                'body_en' => $row['body_en'] ?? null, 'body_hi' => $row['body_hi'] ?? null,
                'group_en' => $row['group_en'] ?? null, 'group_hi' => $row['group_hi'] ?? null,
                'caption_en' => $row['caption_en'] ?? null, 'caption_hi' => $row['caption_hi'] ?? null,
                'sort' => ++$i,
            ];
            // an empty block (nothing typed, no picture) is skipped
            if (!array_filter(array_diff_key($data, ['type' => 1, 'sort' => 1])) && empty($byKey[$key]['image_file']) && empty($row['id'])) continue;

            $sec = (!empty($row['id']) && $existing->has((int) $row['id'])) ? $existing[(int) $row['id']] : new ServiceSection(['service_id' => $s->id]);
            $sec->fill($data);
            if (!empty($row['remove_image'])) { $this->deleteUpload($sec->image); $sec->image = null; }
            if (!empty($byKey[$key]['image_file'])) {
                $this->deleteUpload($sec->image);
                $file = $byKey[$key]['image_file'];
                $name = 'svc-'.$s->id.'-'.now()->format('YmdHis').'-'.substr(md5((string) mt_rand()), 0, 6).'.'.strtolower($file->getClientOriginalExtension());
                $file->move(public_path('uploads/services'), $name);
                $sec->image = 'uploads/services/'.$name;
            }
            if (!$sec->exists || $sec->isDirty(array_merge(array_keys(array_diff_key($data, ['sort' => 1])), ['image']))) $changed = true;
            elseif ($sec->isDirty('sort')) $changed = true;
            $sec->save();
            $keep[] = $sec->id;
        }
        foreach ($existing as $id => $old) {
            if (!in_array($id, $keep, true)) { $this->deleteUpload($old->image); $old->delete(); $changed = true; }
        }
        return $changed;
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    /* ---------- FAQ answers ---------- */

    public function storeAnswer(Request $r, Service $service)
    {
        $a = $service->answers()->create($this->answerData($r) + ['sort' => (int) $service->answers()->max('sort') + 1]);
        $this->afterAnswerSaved($a);
        return redirect()->to(route('admin.services.edit', $service).'#faq')->with('ok', $a->is_published ? 'Answer published on the page.' : 'Answer saved (not public yet).');
    }

    public function updateAnswer(Request $r, Answer $answer)
    {
        $answer->update($this->answerData($r));
        $this->afterAnswerSaved($answer);
        return redirect()->to(route('admin.services.edit', $answer->service_id).'#faq')->with('ok', 'Answer saved.');
    }

    public function destroyAnswer(Answer $answer)
    {
        $sid = $answer->service_id;
        Question::where('answer_id', $answer->id)->update(['status' => 'new', 'answer_id' => null]);
        $answer->delete();
        return redirect()->to(route('admin.services.edit', $sid).'#faq')->with('ok', 'Answer deleted. Its questions are back in the inbox.');
    }

    private function answerData(Request $r): array
    {
        $d = $r->validate([
            'question_en' => 'required|string|max:500', 'question_hi' => 'nullable|string|max:500',
            'answer_en' => 'required|string|max:5000', 'answer_hi' => 'nullable|string|max:5000',
        ]);
        $d['is_published'] = $r->boolean('is_published');
        return $d;
    }

    /** First publish: stamp the date and tell visitors who left an email that their answer is live. */
    public static function afterAnswerSaved(Answer $a): void
    {
        if (!$a->is_published) return;
        if (!$a->published_at) $a->forceFill(['published_at' => now()])->save();
        $s = $a->service;
        foreach ($a->questions()->whereNotNull('email')->whereNull('notified_at')->get() as $q) {
            $hi = $q->lang === 'hi';
            $url = $s->url($hi ? 'hi' : 'en').'#faq';
            $name = $hi && $s->name_hi ? $s->name_hi : $s->name_en;
            $body = $hi
                ? "नमस्ते,\n\n\"{$name}\" के बारे में आपके सवाल का जवाब अब पेज पर है:\n{$url}\n\nधन्यवाद,\n".setting('site_name', 'Helper')
                : "Hello,\n\nThe answer to your question about \"{$name}\" is now on the page:\n{$url}\n\nThanks,\n".setting('site_name', 'Helper');
            try {
                Mail::raw($body, fn ($m) => $m->to($q->email)->subject($hi ? 'आपके सवाल का जवाब आ गया' : 'Your question has been answered'));
                $q->forceFill(['notified_at' => now()])->save();
            } catch (\Throwable $e) {
                report($e); // mail not set up yet: try again the next time this answer is saved
            }
        }
    }

    /* ---------- videos ---------- */

    public function storeVideo(Request $r, Service $service)
    {
        $d = $r->validate([
            'youtube' => 'required|string|max:300',
            'title_en' => 'nullable|string|max:190', 'title_hi' => 'nullable|string|max:190',
            'channel' => 'nullable|string|max:190',
        ]);
        $id = Video::idFrom($d['youtube']);
        if (!$id) throw ValidationException::withMessages(['youtube' => 'That does not look like a YouTube link.']);
        $service->videos()->updateOrCreate(['youtube_id' => $id], [
            'title_en' => $d['title_en'] ?? null, 'title_hi' => $d['title_hi'] ?? null, 'channel' => $d['channel'] ?? null,
            'status' => 'approved', 'source' => 'manual', 'sort' => (int) $service->videos()->max('sort') + 1,
        ]);
        return redirect()->to(route('admin.services.edit', $service).'#videos')->with('ok', 'Video added.');
    }

    public function destroyVideo(Video $video)
    {
        $sid = $video->service_id;
        $video->delete();
        return redirect()->to(route('admin.services.edit', $sid).'#videos')->with('ok', 'Video removed.');
    }
}
