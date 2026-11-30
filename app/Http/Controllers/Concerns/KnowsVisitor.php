<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait KnowsVisitor
{
    /** SHA-256 of the browser's random id + IP + app secret. The raw IP is never stored. */
    private function visitorHash(Request $r, ?string $vid): string
    {
        return hash('sha256', substr((string) $vid, 0, 64).'|'.$r->ip().'|'.config('app.key'));
    }

    /** mobile | tablet | desktop, from the browser's user agent. */
    private function device(Request $r): string
    {
        $ua = (string) $r->userAgent();
        if (preg_match('/iPad|Tablet|PlayBook|Silk|Android(?!.*Mobile)/i', $ua)) return 'tablet';
        if (preg_match('/Mobi|iPhone|iPod|Android|Opera Mini|IEMobile/i', $ua)) return 'mobile';
        return 'desktop';
    }
}
