<?php

use App\Models\Setting;
use Illuminate\Support\HtmlString;

if (!function_exists('setting')) {
    /** Site setting for the request language (?lang=hi) with English fallback. */
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default, app()->getLocale());
    }
}

if (!function_exists('bi')) {
    /** Bilingual text: both languages are rendered, CSS shows the active one (no flash, works without JS). */
    function bi(?string $en, ?string $hi = null, bool $raw = false): HtmlString
    {
        $e = $raw ? (string) $en : e($en);
        if ($hi === null || trim($hi) === '' || $hi === $en) return new HtmlString($e);
        $h = $raw ? $hi : e($hi);
        return new HtmlString('<span data-l="en">'.$e.'</span><span data-l="hi">'.$h.'</span>');
    }
}

if (!function_exists('bset')) {
    /** Bilingual site setting. */
    function bset(string $key, ?string $default = null): HtmlString
    {
        $row = Setting::all_()[$key] ?? null;
        return bi($row->value_en ?? $default, $row->value_hi ?? null);
    }
}

if (!function_exists('nav_categories')) {
    /** Active categories with their active tools (for menus, sheet, "more tools"). */
    function nav_categories()
    {
        static $cache = null;
        return $cache ??= \App\Models\Category::active()
            ->with(['tools' => fn ($q) => $q->where('is_active', true)->orderBy('sort')->orderBy('id')])
            ->get()->filter(fn ($c) => $c->tools->isNotEmpty())->values();
    }
}

if (!function_exists('schema_fix')) {
    /** Old schema blocks hold relative ".html" links — make them absolute clean URLs. */
    function schema_fix($v, string $base)
    {
        if (is_array($v)) return array_map(fn ($x) => schema_fix($x, $base), $v);
        if (is_string($v) && preg_match('~^([a-z0-9-]+)\.html$~', $v, $m)) {
            return $m[1] === 'index' ? $base.'/' : $base.'/'.$m[1];
        }
        return $v;
    }
}

if (!function_exists('compact_count')) {
    /** 1234 → 1.2K, 1500000 → 1.5M */
    function compact_count(int $n): string
    {
        if ($n >= 1000000) return rtrim(rtrim(number_format($n / 1000000, 1), '0'), '.').'M';
        if ($n >= 1000) return rtrim(rtrim(number_format($n / 1000, 1), '0'), '.').'K';
        return (string) $n;
    }
}

if (!function_exists('uses_label')) {
    /** "1.2K uses" in both languages (empty until a tool has been used once). */
    function uses_label(int $n): ?\Illuminate\Support\HtmlString
    {
        if ($n < 1) return null;
        $c = compact_count($n);
        return bi($c.' '.($n === 1 ? 'use' : 'uses'), $c.' बार इस्तेमाल');
    }
}

if (!function_exists('tool_tips')) {
    /** Tips as [['en'=>..., 'hi'=>...], ...] — lines are paired by position. */
    function tool_tips($tool): array
    {
        $split = fn ($s) => array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $s))));
        $en = $split($tool->tips_en);
        $hi = $split($tool->tips_hi);
        return array_map(fn ($t, $i) => ['en' => $t, 'hi' => $hi[$i] ?? null], $en, array_keys($en));
    }
}

if (!function_exists('calc_groups')) {
    /**
     * Calculators split into a few plain groups for menus, home page and footer (instead of one long list of 18+).
     * A calculator added later from the admin and not listed here goes to "Daily use".
     * Returns [['key', 'en', 'hi', Collection $tools], …] and leaves out empty groups.
     */
    function calc_groups($tools): array
    {
        $groups = [
            'loan' => ['Loan & EMI', 'लोन और EMI', ['home-loan-emi-calculator', 'emi-calculator', 'car-loan-emi-calculator', 'personal-loan-emi-calculator', 'home-loan-eligibility-calculator']],
            'save' => ['Savings & investment', 'बचत और निवेश', ['sip-calculator', 'lumpsum-calculator', 'fd-calculator', 'rd-calculator', 'ppf-calculator', 'compound-interest-calculator', 'simple-interest-calculator']],
            'daily' => ['Daily use', 'रोज़ के काम', ['gst-calculator', 'percentage-calculator', 'discount-calculator', 'age-calculator', 'bmi-calculator', 'gratuity-calculator']],
        ];
        $tools = collect($tools);
        $known = collect($groups)->flatMap(fn ($g) => $g[2])->all();
        $out = [];
        foreach ($groups as $key => [$en, $hi, $slugs]) {
            $list = $tools->filter(fn ($t) => in_array($t->slug, $slugs, true))->sortBy(fn ($t) => array_search($t->slug, $slugs, true))->values();
            if ($key === 'daily') $list = $list->concat($tools->reject(fn ($t) => in_array($t->slug, $known, true)));
            if ($list->isNotEmpty()) $out[] = [$key, $en, $hi, $list];
        }
        return $out;
    }
}

if (!function_exists('calc_popular')) {
    /** The calculators people look for most, in this order (for the home page block and the footer). */
    function calc_popular($tools, int $limit = 8)
    {
        $order = ['home-loan-emi-calculator', 'emi-calculator', 'sip-calculator', 'fd-calculator', 'gst-calculator', 'age-calculator', 'percentage-calculator', 'simple-interest-calculator', 'ppf-calculator', 'rd-calculator'];
        $tools = collect($tools);
        return $tools->filter(fn ($t) => in_array($t->slug, $order, true))->sortBy(fn ($t) => array_search($t->slug, $order, true))
            ->concat($tools->reject(fn ($t) => in_array($t->slug, $order, true)))->take($limit)->values();
    }
}

if (!function_exists('meta_desc')) {
    /**
     * Meta description that fits Google's snippet (≤ 160 characters): whole sentences while they fit,
     * otherwise cut at a word with "…". The admin text itself is not changed.
     */
    function meta_desc(?string $text, int $max = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)));
        if (mb_strlen($text) <= $max) return $text;
        $out = '';
        foreach (preg_split('/(?<=[.!?।])\s+/u', $text) as $sentence) {
            $next = $out === '' ? $sentence : $out.' '.$sentence;
            if (mb_strlen($next) > $max) break;
            $out = $next;
        }
        if (mb_strlen($out) >= 90) return $out;
        $cut = mb_substr($text, 0, $max - 1);
        $cut = preg_replace('/[\s,;:–-]+\S*$/u', '', $cut) ?: $cut;
        return rtrim($cut, " ,;:–-").'…';
    }
}

if (!function_exists('site_base')) {
    /** Public site URL without a trailing slash (admin setting, else the current host). */
    function site_base(): string
    {
        return rtrim(\App\Models\Setting::get('canonical_base') ?: url('/'), '/');
    }
}
