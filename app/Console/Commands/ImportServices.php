<?php

namespace App\Console\Commands;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Load researched service guides from database/seeders/data/services/*.json (one file per service).
 * Each file replaces that service's sections, FAQs and researched videos; videos and FAQs added by hand stay.
 * The Hindi is marked "AI draft" and both review ticks stay off, so the admin list keeps showing "Needs review"
 * until a person checks the page and presses Publish there.
 */
class ImportServices extends Command
{
    protected $signature = 'helper:import-services {--publish : make the imported pages live} {--only= : comma separated slugs}';
    protected $description = 'Import researched e-Mitra service guides from JSON';

    private const CATEGORIES = [
        'certificates' => ['Certificates', 'प्रमाण पत्र', 'file-badge', '#0a84ff', 1, 'img/services/certificates.svg'],
        'identity-family' => ['Identity and family', 'पहचान और परिवार', 'id-card', '#5e5ce6', 2, 'img/services/identity.svg'],
        'pension-schemes' => ['Pension and schemes', 'पेंशन और योजनाएँ', 'hand-heart', '#ff9500', 3, 'img/services/default.svg',
            'Social security pensions and welfare schemes of Rajasthan, and how to apply for them.', 'राजस्थान की सामाजिक सुरक्षा पेंशन और कल्याण योजनाएँ, और उनमें आवेदन का तरीका।'],
    ];

    public function handle(): int
    {
        $files = File::glob(database_path('seeders/data/services/*.json'));
        $only = array_filter(explode(',', (string) $this->option('only')));
        $n = 0;
        foreach ($files as $i => $file) {
            $d = json_decode(File::get($file), true);
            if (!is_array($d) || empty($d['slug']) || empty($d['name_en'])) { $this->error('Skipped (bad JSON): '.basename($file)); continue; }
            if ($only && !in_array($d['slug'], $only, true)) continue;
            DB::transaction(fn () => $this->importOne($d, $i + 1));
            $this->line(' ✓ '.$d['slug']);
            $n++;
        }
        $this->info("$n service(s) imported".($this->option('publish') ? ' and published.' : ' as drafts.'));
        return self::SUCCESS;
    }

    private function category(string $slug): ?ServiceCategory
    {
        $c = self::CATEGORIES[$slug] ?? null;
        if (!$c) return ServiceCategory::where('slug', $slug)->first();
        $cat = ServiceCategory::firstOrCreate(['slug' => $slug], ['name_en' => $c[0], 'name_hi' => $c[1], 'icon' => $c[2], 'color' => $c[3], 'sort' => $c[4]]);
        $cat->forceFill(['banner' => $cat->banner ?: $c[5], 'desc_en' => $cat->desc_en ?: ($c[6] ?? null), 'desc_hi' => $cat->desc_hi ?: ($c[7] ?? null)])->save();
        return $cat;
    }

    private function importOne(array $d, int $sort): void
    {
        $txt = fn ($k) => isset($d[$k]) ? trim((string) $d[$k]) : null;
        $s = Service::firstOrNew(['slug' => $d['slug']]);
        $publish = (bool) $this->option('publish');
        $s->fill([
            'service_category_id' => $this->category((string) ($d['category'] ?? 'certificates'))?->id,
            'name_en' => $txt('name_en'), 'name_hi' => $txt('name_hi'), 'aliases' => mb_substr((string) $txt('aliases'), 0, 500),
            'summary_en' => $txt('summary_en'), 'summary_hi' => $txt('summary_hi'),
            'documents_en' => $txt('documents_en'), 'documents_hi' => $txt('documents_hi'),
            'fees_en' => $txt('fees_en'), 'fees_hi' => $txt('fees_hi'),
            'time_en' => mb_substr((string) $txt('time_en'), 0, 500), 'time_hi' => mb_substr((string) $txt('time_hi'), 0, 500),
            'steps_en' => null, 'steps_hi' => null,   // the steps live in the tabbed sections
            'notes_en' => $txt('notes_en'), 'notes_hi' => $txt('notes_hi'),
            'official_url' => $txt('official_url'), 'source_name' => $txt('source_name'),
            'meta_desc_en' => $txt('meta_desc_en'), 'meta_desc_hi' => $txt('meta_desc_hi'),
            'hi_origin' => 'ai_draft', 'en_reviewed' => false, 'hi_reviewed' => false, 'reviewed_by' => null, 'reviewed_at' => null,
        ]);
        if (!$s->exists) $s->sort = $sort;
        if ($publish) { $s->status = 'published'; $s->content_updated_at = now(); }
        elseif (!$s->exists) $s->status = 'draft';
        $s->save();

        $s->sections()->delete();
        foreach (array_values($d['sections'] ?? []) as $i => $sec) {
            $s->sections()->create([
                'type' => in_array($sec['type'] ?? '', ['text', 'list', 'steps', 'links', 'note'], true) ? $sec['type'] : 'text',
                'title_en' => $sec['title_en'] ?? null, 'title_hi' => $sec['title_hi'] ?? null,
                'body_en' => $sec['body_en'] ?? null, 'body_hi' => $sec['body_hi'] ?? null,
                'group_en' => $sec['group_en'] ?? null, 'group_hi' => $sec['group_hi'] ?? null, 'sort' => $i + 1,
            ]);
        }

        // FAQs: researched ones are replaced; answers written for visitors' questions are kept
        $s->answers()->whereNotIn('id', fn ($q) => $q->select('answer_id')->from('questions')->whereNotNull('answer_id'))->delete();
        foreach (array_values($d['faqs'] ?? []) as $i => $f) {
            $s->answers()->create(['question_en' => $f['q_en'], 'question_hi' => $f['q_hi'] ?? null, 'answer_en' => $f['a_en'], 'answer_hi' => $f['a_hi'] ?? null,
                'is_published' => true, 'published_at' => now(), 'sort' => $i + 1]);
        }

        $s->videos()->where('source', 'research')->delete();
        $vids = array_filter(array_merge([$d['video'] ?? null], $d['videos_alt'] ?? []), fn ($v) => is_array($v) && preg_match('~^[A-Za-z0-9_-]{11}$~', $v['youtube_id'] ?? ''));
        foreach (array_values($vids) as $i => $v) {
            $s->videos()->updateOrCreate(['youtube_id' => $v['youtube_id']], [
                'title_en' => mb_substr((string) ($v['title'] ?? ''), 0, 190) ?: null, 'channel' => mb_substr((string) ($v['channel'] ?? ''), 0, 190) ?: null,
                'lang' => 'hi', 'status' => 'approved', 'source' => 'research', 'sort' => $i + 1,
            ]);
        }
    }
}
