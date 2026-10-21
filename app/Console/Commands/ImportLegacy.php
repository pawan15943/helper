<?php

namespace App\Console\Commands;

use DOMDocument;
use DOMXPath;
use Illuminate\Console\Command;

/**
 * One-off converter: reads the old static HTML pages from _legacy/ and writes
 *  - resources/views/tools/{slug}.blade.php  (tool body + script only; header/footer/about come from the layout)
 *  - database/seeders/data/tools.json         (SEO, About text, menu labels)
 *  - database/seeders/data/pages.json         (privacy / terms)
 */
class ImportLegacy extends Command
{
    protected $signature = 'helper:import-legacy';
    protected $description = 'Convert legacy HTML pages into Blade views + seed data';

    private string $src;

    public function handle(): int
    {
        $this->src = base_path('_legacy');
        $index = $this->indexMeta();
        $tools = [];

        foreach ($index['tools'] as $slug => $meta) {
            $file = "{$this->src}/{$slug}.html";
            if (!is_file($file)) { $this->warn("missing $file"); continue; }
            $tools[] = $this->convertTool($slug, $meta, file_get_contents($file));
            $this->info("converted $slug");
        }

        file_put_contents(database_path('seeders/data/tools.json'), json_encode([
            'tools' => $tools, 'tiles' => $index['tiles'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));

        $pages = [];
        foreach (['privacy', 'terms'] as $p) $pages[] = $this->convertPage($p);
        file_put_contents(database_path('seeders/data/pages.json'),
            json_encode($pages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));

        return self::SUCCESS;
    }

    private function dom(string $html): array
    {
        $d = new DOMDocument();
        libxml_use_internal_errors(true);
        $d->loadHTML('<?xml encoding="utf-8"?>'.$html);
        libxml_clear_errors();
        return [$d, new DOMXPath($d)];
    }

    private function inner(\DOMNode $n): string
    {
        $h = '';
        foreach ($n->childNodes as $c) $h .= $n->ownerDocument->saveHTML($c);
        return $h;
    }

    /** category / icon / names / descriptions from the old home page */
    private function indexMeta(): array
    {
        [$d, $x] = $this->dom(file_get_contents("{$this->src}/index.html"));
        $tools = [];
        $sort = 0;
        foreach ($x->query('//li[@data-tool]') as $li) {
            $a = $x->query('.//a', $li)->item(0);
            $slug = basename($a->getAttribute('href'), '.html');
            $ico = $x->query('.//span[contains(@class,"ico")]', $li)->item(0);
            preg_match('/--ic:var\(--c-(\w+)\)/', $ico->getAttribute('style'), $m);
            $title = $x->query('.//span[@class="row-title"]/span[1]', $li)->item(0);
            $sub = $x->query('.//span[contains(@class,"row-sub")]', $li)->item(0);
            $badge = $x->query('.//span[@class="badge"]', $li)->item(0);
            $tools[$slug] = [
                'category' => $li->getAttribute('data-cat'),
                'icon' => $x->query('.//i[@data-lucide]', $li)->item(0)->getAttribute('data-lucide'),
                'color' => $m[1] ?? null,
                'name_en' => trim($title->textContent),
                'name_hi' => $title->getAttribute('data-hi'),
                'desc_en' => trim($sub->textContent),
                'desc_hi' => $sub->getAttribute('data-hi'),
                'badge_en' => $badge ? trim($badge->textContent) : null,
                'badge_hi' => $badge ? $badge->getAttribute('data-hi') : null,
                'keywords' => $li->getAttribute('data-k'),
                'sort' => ++$sort,
            ];
        }
        $tiles = [];
        foreach ($x->query('//a[contains(@class,"tile")]') as $i => $a) {
            $slug = basename($a->getAttribute('href'), '.html');
            $h3 = $x->query('.//h3', $a)->item(0);
            $p = $x->query('.//p', $a)->item(0);
            $tiles[$slug] = [
                'tile_title_en' => trim($h3->textContent), 'tile_title_hi' => $h3->getAttribute('data-hi'),
                'tile_desc_en' => trim($p->textContent), 'tile_desc_hi' => $p->getAttribute('data-hi'),
                'sort' => $i + 1,
            ];
        }
        return ['tools' => $tools, 'tiles' => $tiles];
    }

    private function convertTool(string $slug, array $meta, string $h): array
    {
        $title = html_entity_decode($this->first('/<title>(.*?)<\/title>/s', $h));
        $desc = html_entity_decode($this->first('/<meta name="description" content="(.*?)">/s', $h));
        $keys = html_entity_decode($this->first('/<meta name="keywords" content="(.*?)">/s', $h));
        $ogImg = $this->first('/<meta property="og:image" content="(.*?)">/s', $h);

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $h, $m);
        $schema = array_values(array_filter(array_map(fn ($j) => json_decode($j, true), $m[1])));

        $hiT = $hiD = null;
        if (preg_match('/hi:\{t:("(?:[^"\\\\]|\\\\.)*"),d:("(?:[^"\\\\]|\\\\.)*")\}/', $h, $mm)) {
            $hiT = json_decode($mm[1]);
            $hiD = json_decode($mm[2]);
        }

        // About block (en / hi)
        preg_match('/<section id="about".*?<\/section>/s', $h, $s);
        [$d, $x] = $this->dom($s[0] ?? '');
        $aboutEn = $aboutHi = '';
        foreach ($x->query('//section[@id="about"]/div/div[@data-l]') as $div) {
            $clean = preg_replace('/\sstyle="[^"]*"/', '', $this->inner($div));
            if ($div->getAttribute('data-l') === 'hi') $aboutHi = $clean; else $aboutEn = $clean;
        }

        // Tool body: everything inside <x-dc>…</x-dc> minus the old header
        preg_match('/<x-dc>.*<\/x-dc>/s', $h, $dc);
        $body = $dc[0];
        $body = preg_replace('/<header\b.*?<\/header>\n?/s', '', $body, 1);
        $body = str_replace([
            'html[data-theme="dark"]{filter:invert(.92) hue-rotate(180deg)}',
            'html[data-theme="dark"] img,html[data-theme="dark"] canvas,html[data-theme="dark"] video,html[data-theme="dark"] [data-keep],html[data-theme="dark"] [style*="url("]{filter:invert(1) hue-rotate(180deg)}',
            'html{transition:filter .25s}',
        ], '', $body);

        preg_match('/<script type="text\/x-dc" data-dc-script>.*<\/script>/s', $h, $sc);
        $script = $sc[0];
        // theme is owned by the site layout now
        $script = preg_replace('/applyTheme\(\) \{[^\n]*\}\n/', "applyTheme() {}\n", $script, 1);
        // the tool must never write the theme back on each re-render (it holds a stale copy)
        $script = str_replace(' document.documentElement.dataset.theme = this.state.theme;', '', $script);
        // language switch lives in the shared header: listen for it
        $script = preg_replace('/componentDidMount\(\) \{/',
            "componentDidMount() { window.addEventListener('helper:lang', () => { try { this.setState({ lang: localStorage.getItem('helper-lang') === 'hi' ? 'hi' : 'en' }); } catch (e) {} });",
            $script, 1);
        // never translate the shared header / footer text (they are bilingual already)
        $script = str_replace("p.closest('#about')", "p.closest('#about,[data-notr]')", $script);
        if (!str_contains($script, '[data-notr]')) {
            $script = preg_replace('/acceptNode: \(n\) => \{ const p = n\.parentElement; return !p \|\|/', "acceptNode: (n) => { const p = n.parentElement; return !p || p.closest('#about,[data-notr]') ||", $script, 1);
        }

        $view = "@extends('layouts.site')\n\n@section('content')\n@verbatim\n{$body}\n@endverbatim\n@include('partials.tool-about')\n@verbatim\n{$script}\n@endverbatim\n@endsection\n";
        file_put_contents(resource_path("views/tools/{$slug}.blade.php"), $view);

        $cat = $meta['category'];
        return [
            'slug' => $slug, 'view' => $slug, 'category' => $cat,
            'name_en' => $meta['name_en'], 'name_hi' => $meta['name_hi'],
            'desc_en' => $meta['desc_en'], 'desc_hi' => $meta['desc_hi'],
            'badge_en' => $meta['badge_en'], 'badge_hi' => $meta['badge_hi'],
            'icon' => $meta['icon'], 'color' => $meta['color'],
            'search_keywords' => $meta['keywords'], 'sort' => $meta['sort'],
            'menu_sub_en' => $this->menuSub($slug),
            'meta_title_en' => $title, 'meta_title_hi' => $hiT,
            'meta_desc_en' => $desc, 'meta_desc_hi' => $hiD,
            'meta_keywords' => $keys, 'og_image' => $ogImg ?: null,
            'schema_json' => json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'about_en' => $aboutEn, 'about_hi' => $aboutHi,
        ];
    }

    /** the small grey line under each tool in the old header dropdown */
    private function menuSub(string $slug): ?string
    {
        static $map = null;
        if ($map === null) {
            $h = file_get_contents("{$this->src}/pdf-manager.html");
            preg_match_all('/<a href="([\w-]+)\.html" class="portal-drop-item"><span>.*?<\/span><span class="portal-drop-sub">(.*?)<\/span>/', $h, $m, PREG_SET_ORDER);
            $map = [];
            foreach ($m as $r) $map[$r[1]] = html_entity_decode($r[2]);
        }
        return $map[$slug] ?? null;
    }

    private function convertPage(string $slug): array
    {
        $h = file_get_contents("{$this->src}/{$slug}.html");
        [$d, $x] = $this->dom($h);
        $art = $x->query('//article')->item(0);
        $titleEl = $x->query('.//h1', $art)->item(0);
        $titleEn = trim($titleEl->textContent);
        $titleHi = $titleEl->getAttribute('data-hi');
        $titleEl->parentNode->removeChild($titleEl);

        $build = function (string $lang) use ($art, $d) {
            $c = $art->cloneNode(true);
            $x = new DOMXPath($d);
            foreach ($x->query('.//*[@data-hi]', $c) as $el) {
                if ($lang === 'hi') {
                    while ($el->firstChild) $el->removeChild($el->firstChild);
                    $el->appendChild($d->createTextNode($el->getAttribute('data-hi')));
                }
                $el->removeAttribute('data-hi');
            }
            $out = '';
            foreach ($c->childNodes as $n) $out .= $d->saveHTML($n);
            return trim($out);
        };

        return [
            'slug' => $slug, 'title_en' => $titleEn, 'title_hi' => $titleHi,
            'body_en' => $build('en'), 'body_hi' => $build('hi'),
            'meta_desc_en' => html_entity_decode($this->first('/<meta name="description" content="(.*?)">/s', $h)),
        ];
    }

    private function first(string $re, string $s): string
    {
        return preg_match($re, $s, $m) ? $m[1] : '';
    }
}
