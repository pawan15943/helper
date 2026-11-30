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
