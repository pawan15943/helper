<?php

namespace App\Support;

/**
 * Search helper for Hindi, English and Hinglish.
 * key() turns any of "आय प्रमाण पत्र", "aay pramaan patra" or "Aay Praman Patr" into the same loose Latin form
 * ("ay praman patr"), so one search box finds a service whichever way the visitor types it.
 */
class Hinglish
{
    private const CONS = [
        'क' => 'k', 'ख' => 'kh', 'ग' => 'g', 'घ' => 'gh', 'ङ' => 'n',
        'च' => 'ch', 'छ' => 'chh', 'ज' => 'j', 'झ' => 'jh', 'ञ' => 'n',
        'ट' => 't', 'ठ' => 'th', 'ड' => 'd', 'ढ' => 'dh', 'ण' => 'n',
        'त' => 't', 'थ' => 'th', 'द' => 'd', 'ध' => 'dh', 'न' => 'n',
        'प' => 'p', 'फ' => 'ph', 'ब' => 'b', 'भ' => 'bh', 'म' => 'm',
        'य' => 'y', 'र' => 'r', 'ल' => 'l', 'ळ' => 'l', 'व' => 'v',
        'श' => 'sh', 'ष' => 'sh', 'स' => 's', 'ह' => 'h',
    ];
    private const NUKTA = ['क' => 'q', 'ख' => 'kh', 'ग' => 'g', 'ज' => 'z', 'ड' => 'r', 'ढ' => 'rh', 'फ' => 'f'];
    private const VOWELS = [
        'अ' => 'a', 'आ' => 'aa', 'इ' => 'i', 'ई' => 'ee', 'उ' => 'u', 'ऊ' => 'oo', 'ऋ' => 'ri',
        'ए' => 'e', 'ऐ' => 'ai', 'ओ' => 'o', 'औ' => 'au', 'ऍ' => 'e', 'ऑ' => 'o',
    ];
    private const MATRAS = [
        'ा' => 'aa', 'ि' => 'i', 'ी' => 'ee', 'ु' => 'u', 'ू' => 'oo', 'ृ' => 'ri',
        'े' => 'e', 'ै' => 'ai', 'ो' => 'o', 'ौ' => 'au', 'ॅ' => 'e', 'ॉ' => 'o',
    ];
    private const SIGNS = ['ं' => 'n', 'ँ' => 'n', 'ः' => 'h', '।' => ' ', '॥' => ' '];
    private const VIRAMA = '्';
    private const NUKTA_SIGN = '़';

    /** Devanagari → plain Latin letters (rough, for matching only). Other text passes through. */
    public static function latin(string $s): string
    {
        $chars = mb_str_split($s);
        $out = '';
        for ($i = 0, $n = count($chars); $i < $n; $i++) {
            $c = $chars[$i];
            if (isset(self::CONS[$c])) {
                $next = $chars[$i + 1] ?? '';
                if ($next === self::NUKTA_SIGN) { $out .= self::NUKTA[$c] ?? self::CONS[$c]; $i++; $next = $chars[$i + 1] ?? ''; }
                else $out .= self::CONS[$c];
                if (isset(self::MATRAS[$next])) { $out .= self::MATRAS[$next]; $i++; }
                elseif ($next === self::VIRAMA) { $i++; }
                else $out .= 'a';
            } elseif (isset(self::VOWELS[$c])) {
                $out .= self::VOWELS[$c];
            } elseif (isset(self::SIGNS[$c])) {
                $out .= self::SIGNS[$c];
            } elseif ($c >= '०' && $c <= '९') {
                $out .= (string) (mb_ord($c) - mb_ord('०'));
            } elseif ($c === self::NUKTA_SIGN || $c === self::VIRAMA) {
                // stray sign: skip
            } else {
                $out .= $c;
            }
        }
        return $out;
    }

    /** Loose matching key: lower case, Latin only, common Hinglish spelling differences folded together. */
    public static function key(string $s): string
    {
        $s = mb_strtolower(self::latin($s));
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s);
        $words = [];
        foreach (preg_split('/\s+/', trim($s)) as $w) {
            if ($w === '') continue;
            $w = strtr($w, ['ph' => 'f', 'w' => 'v', 'z' => 'j', 'q' => 'k', 'ck' => 'k', 'x' => 'ks']);
            $w = preg_replace('/([bcdfgjklmnprstvy])h/', '$1', $w);  // bh→b, sh→s, kh→k …
            $w = strtr($w, ['ee' => 'i', 'oo' => 'u', 'aa' => 'a']);
            $w = preg_replace('/(.)\1+/', '$1', $w);                // pattra → patra
            if (strlen($w) > 2) $w = preg_replace('/a$/', '', $w);   // patra → patr (Hindi drops the last "a")
            $words[] = $w;
        }
        return implode(' ', $words);
    }

    /** Does the query match a text that was already turned into a key? Every query word must appear in it. */
    public static function matches(string $query, string $haystackKey): bool
    {
        $q = self::key($query);
        if ($q === '') return true;
        $hay = ' '.$haystackKey.' ';
        foreach (explode(' ', $q) as $w) {
            // one letter only matches a whole word ("zzzz" folds to "j" and must not find every "j…" word)
            if (strlen($w) < 2) { if (!str_contains($hay, ' '.$w.' ')) return false; continue; }
            if (!str_contains($hay, ' '.$w) && !(strlen($w) > 3 && str_contains($hay, $w))) return false;
        }
        return true;
    }
}
