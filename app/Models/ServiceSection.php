<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** One block of a service page: text, bullet list, numbered steps, download links or a highlighted note. */
class ServiceSection extends Model
{
    public const TYPES = ['text' => 'Paragraphs', 'list' => 'Bullet list', 'steps' => 'Numbered steps', 'links' => 'Download / links', 'note' => 'Highlighted note'];

    protected $guarded = [];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function t(string $field, ?string $lang = null): ?string
    {
        $lang ??= app()->getLocale();
        $hi = $this->{$field.'_hi'} ?? null;
        return ($lang === 'hi' && filled($hi)) ? $hi : $this->{$field.'_en'};
    }

    /** Anchor for the table of contents (from the English title, so it is the same in both languages). */
    public function anchor(): string
    {
        return 's-'.(Str::slug((string) ($this->group_en ?: $this->title_en)) ?: $this->id);
    }

    /** Lines for list / steps, with leading "1." or "-" removed. */
    public function lines(?string $lang = null): array
    {
        return array_values(array_filter(array_map(
            fn ($l) => trim(preg_replace('/^\s*(\d+[.)]|[-•*])\s*/u', '', $l)),
            preg_split('/\R/u', (string) $this->t('body', $lang))
        )));
    }

    /** "Label | https://…" per line → [[label, url], …] (only http/https links are kept). */
    public function links(?string $lang = null): array
    {
        $out = [];
        foreach ($this->lines($lang) as $l) {
            [$label, $url] = array_pad(array_map('trim', explode('|', $l, 2)), 2, '');
            if ($url === '' && preg_match('~^https?://~', $label)) [$label, $url] = [parse_url($label, PHP_URL_HOST), $label];
            if (preg_match('~^https?://~i', $url)) $out[] = [$label ?: $url, $url];
        }
        return $out;
    }

    /** Text sections: simple HTML is kept (admin-written); plain text gets paragraphs. */
    public function html(?string $lang = null): string
    {
        $b = trim((string) $this->t('body', $lang));
        if ($b === '') return '';
        if (preg_match('/<(p|ul|ol|li|b|strong|a|br|h3|em)\b/i', $b)) return $b;
        return implode('', array_map(fn ($p) => '<p>'.nl2br(e(trim($p))).'</p>', preg_split('/\R{2,}/u', $b)));
    }
}
