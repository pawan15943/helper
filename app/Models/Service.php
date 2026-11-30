<?php

namespace App\Models;

use App\Support\Hinglish;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public const STATUSES = ['draft', 'published'];
    public const HI_ORIGINS = ['official' => 'Official Hindi text', 'manual' => 'Written by our team', 'ai_draft' => 'AI draft (needs review)'];
    /** Fields whose change moves the public "Last updated" date. */
    public const CONTENT = ['name_en', 'name_hi', 'summary_en', 'summary_hi', 'steps_en', 'steps_hi', 'documents_en', 'documents_hi',
        'fees_en', 'fees_hi', 'time_en', 'time_hi', 'notes_en', 'notes_hi', 'official_url'];

    protected $guarded = [];
    protected $casts = [
        'en_reviewed' => 'boolean', 'hi_reviewed' => 'boolean',
        'content_updated_at' => 'datetime', 'reviewed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Service $s) {
            $cat = $s->service_category_id ? ServiceCategory::find($s->service_category_id) : null; // not ->category: it may be stale
            $s->search_text = Hinglish::key(implode(' ', [$s->name_en, $s->name_hi, $s->aliases, $s->slug, $cat?->name_en, $cat?->name_hi]));
        });
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function videos()
    {
        return $this->hasMany(Video::class)->orderBy('sort')->orderBy('id');
    }

    public function sections()
    {
        return $this->hasMany(ServiceSection::class)->orderBy('sort')->orderBy('id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class)->orderBy('sort')->orderBy('id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->latest();
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /** Public URL in one language: /services/x or /hi/services/x */
    public function url(?string $lang = null): string
    {
        return ($lang ?? app()->getLocale()) === 'hi' ? route('services.show.hi', $this->slug) : route('services.show', $this->slug);
    }

    /** Text for the current language, English when the Hindi is still empty. */
    public function t(string $field, ?string $lang = null): ?string
    {
        $lang ??= app()->getLocale();
        $hi = $this->{$field.'_hi'} ?? null;
        return ($lang === 'hi' && filled($hi)) ? $hi : $this->{$field.'_en'};
    }

    /** True when the Hindi page would fall back to English for this field. */
    public function missingHi(string $field): bool
    {
        return filled($this->{$field.'_en'}) && blank($this->{$field.'_hi'});
    }

    /** "one item per line" fields as a clean list */
    public function lines(string $field, ?string $lang = null): array
    {
        return array_values(array_filter(array_map(
            fn ($l) => trim(preg_replace('/^\s*(\d+[.)]|[-•*])\s*/u', '', $l)),
            preg_split('/\R/u', (string) $this->t($field, $lang))
        )));
    }

    /** Both languages checked — the rule for going live. */
    public function reviewed(): bool
    {
        return $this->en_reviewed && $this->hi_reviewed;
    }

    /** Glossary check: official English terms used in the English text whose official Hindi form is missing in the Hindi text. */
    public function glossaryIssues(): array
    {
        $en = mb_strtolower(implode(' ', array_map(fn ($f) => (string) $this->{$f.'_en'}, ['name', 'summary', 'documents', 'fees']))
            .' '.$this->sections->map(fn ($x) => $x->title_en.' '.$x->body_en)->implode(' '));
        $hi = implode(' ', array_map(fn ($f) => (string) $this->{$f.'_hi'}, ['name', 'summary', 'documents', 'fees']))
            .' '.$this->sections->map(fn ($x) => $x->title_hi.' '.$x->body_hi)->implode(' ');
        if (trim($hi) === '') return [];
        $issues = [];
        foreach (GlossaryTerm::all() as $g) {
            foreach (array_filter(array_map('trim', explode(',', (string) $g->wrong_hi))) as $bad) {
                if (str_contains($hi, $bad)) $issues[] = "Hindi uses “{$bad}” — the official term is “{$g->term_hi}”.";
            }
            if (str_contains($en, mb_strtolower($g->term_en)) && !str_contains($hi, $g->term_hi)) {
                $issues[] = "English mentions “{$g->term_en}” but the Hindi text does not use “{$g->term_hi}”.";
            }
        }
        return array_values(array_unique($issues));
    }
}
