<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Tool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SEO rules for the public site: canonical + hreflang pairs, one h1, valid JSON-LD tied to one site entity,
 * share image, sitemap / robots / llms.txt, and clean-URL redirects from the old .html pages.
 */
class SeoTest extends TestCase
{
    use RefreshDatabase;

    private const BASE = 'https://helper.example';

    protected function setUp(): void
    {
        parent::setUp();
        // settings are read once per PHP process (static cache), so every test uses the same rows
        foreach ([
            'site_name' => ['Helper', 'Helper'],
            'site_tagline' => ['Free tools', 'मुफ़्त टूल्स'],
            'canonical_base' => [self::BASE, null],
            'home_meta_title' => ['Free CSC Tools | Helper', 'मुफ़्त टूल्स | Helper'],
            'home_meta_desc' => ['Free online tools for CSC across India.', 'पूरे भारत के लिए मुफ़्त टूल्स।'],
        ] as $key => [$en, $hi]) {
            Setting::create(['key' => $key, 'value_en' => $en, 'value_hi' => $hi]);
        }
        $cat = Category::create(['slug' => 'calculators', 'name_en' => 'Calculators', 'name_hi' => 'कैलकुलेटर']);
        Tool::create([
            'category_id' => $cat->id, 'slug' => 'gst-calculator', 'view' => 'gst-calculator',
            'name_en' => 'GST Calculator', 'name_hi' => 'GST कैलकुलेटर',
            'meta_title_en' => 'GST Calculator | Helper', 'meta_title_hi' => 'GST कैलकुलेटर | Helper',
            'meta_desc_en' => str_repeat('Add or remove GST at any rate with the CGST and SGST split. ', 5),
            'schema_json' => json_encode([
                ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'GST Calculator', 'url' => 'gst-calculator.html', 'isPartOf' => ['@type' => 'WebSite', 'name' => 'Helper']],
                ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Helper', 'item' => 'index.html']]],
            ]),
        ]);
        Tool::create(['category_id' => $cat->id, 'slug' => 'old-tool', 'view' => 'gst-calculator', 'name_en' => 'Old', 'is_active' => false]);
        Page::create(['slug' => 'privacy', 'title_en' => 'Privacy', 'is_active' => true]);
    }

    private function ldBlocks(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        return array_map(function ($json) {
            $this->assertStringNotContainsString('<?php', $json);
            $data = json_decode($json, true);
            $this->assertIsArray($data, 'JSON-LD must decode: '.$json);
            return $data;
        }, $m[1]);
    }

    public function test_tool_page_has_one_h1_self_canonical_and_hreflang_pair(): void
    {
        $html = $this->get('/gst-calculator')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('<link rel="canonical" href="'.self::BASE.'/gst-calculator">', $html);
        $this->assertStringContainsString('hreflang="en-IN" href="'.self::BASE.'/gst-calculator"', $html);
        $this->assertStringContainsString('hreflang="hi-IN" href="'.self::BASE.'/gst-calculator?lang=hi"', $html);
        $this->assertStringContainsString('hreflang="x-default" href="'.self::BASE.'/gst-calculator"', $html);
    }

    public function test_hindi_copy_names_itself_as_canonical(): void
    {
        $html = $this->get('/gst-calculator?lang=hi')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="hi"', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.self::BASE.'/gst-calculator?lang=hi">', $html);
        $this->assertStringContainsString('<title>GST कैलकुलेटर | Helper</title>', $html);
    }

    public function test_meta_description_fits_the_snippet_and_share_tags_are_set(): void
    {
        $html = $this->get('/gst-calculator')->getContent();

        preg_match('#<meta name="description" content="([^"]*)">#', $html, $m);
        $this->assertNotEmpty($m);
        $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($m[1])));
        $this->assertStringContainsString('<meta property="og:image" content="'.url('img/og-default.jpg').'">', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);
        $this->assertFileExists(public_path('img/og-default.jpg'));
    }

    public function test_tool_schema_is_tied_to_the_site_entity_with_a_real_breadcrumb(): void
    {
        $blocks = $this->ldBlocks($this->get('/gst-calculator')->getContent());
        $app = collect($blocks)->firstWhere('@type', 'WebApplication');
        $crumbs = collect($blocks)->where('@type', 'BreadcrumbList');

        $this->assertSame(self::BASE.'/gst-calculator', $app['url']);
        $this->assertSame(['@id' => self::BASE.'/#website'], $app['isPartOf']);
        $this->assertCount(1, $crumbs, 'only one breadcrumb, built from the page');
        $this->assertSame(['Home', 'GST Calculator'], array_column($crumbs->first()['itemListElement'], 'name'));
    }

    public function test_home_schema_has_one_organization_website_and_tool_list(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $graph = collect($this->ldBlocks($html))->firstWhere('@graph')['@graph'];

        $this->assertSame(['Organization', 'WebSite', 'ItemList'], array_column($graph, '@type'));
        $this->assertSame(self::BASE.'/#org', $graph[0]['@id']);
        $this->assertSame(['@id' => self::BASE.'/#org'], $graph[1]['publisher']);
        $this->assertSame([self::BASE.'/gst-calculator'], array_column($graph[2]['itemListElement'], 'url'), 'inactive tools are left out');
        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_sitemap_lists_both_languages_and_leaves_out_inactive_tools(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->getContent();

        $this->assertNotFalse(simplexml_load_string($xml), 'sitemap must be valid XML');
        $this->assertStringContainsString('<loc>'.self::BASE.'/gst-calculator</loc>', $xml);
        $this->assertStringContainsString('<loc>'.self::BASE.'/gst-calculator?lang=hi</loc>', $xml);
        $this->assertStringContainsString('<loc>'.self::BASE.'/privacy</loc>', $xml);
        $this->assertStringContainsString('<lastmod>', $xml);
        $this->assertStringNotContainsString('old-tool', $xml);
        $this->assertStringNotContainsString('/admin', $xml);
    }

    public function test_robots_blocks_private_paths_and_links_the_sitemap(): void
    {
        $txt = $this->get('/robots.txt')->assertOk()->getContent();

        foreach (['/admin', '/visit', '/feedback', '/services/search'] as $path) {
            $this->assertStringContainsString("Disallow: {$path}\n", $txt);
        }
        $this->assertStringContainsString('Sitemap: '.self::BASE.'/sitemap.xml', $txt);
    }

    public function test_llms_txt_lists_live_tools_only(): void
    {
        $txt = $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=utf-8')->getContent();

        $this->assertStringStartsWith('# Helper', $txt);
        $this->assertStringContainsString('['.'GST Calculator]('.self::BASE.'/gst-calculator)', $txt);
        $this->assertStringNotContainsString('old-tool', $txt);
    }

    public function test_old_html_urls_redirect_once_to_the_clean_url(): void
    {
        $this->get('/gst-calculator.html')->assertStatus(301)->assertRedirect(url('/gst-calculator'));
        $this->get('/index.html')->assertStatus(301)->assertRedirect(url('/'));
    }

    public function test_inactive_tool_and_admin_are_not_indexable(): void
    {
        $this->get('/old-tool')->assertNotFound();
        $this->get('/admin/login')->assertOk()->assertSee('<meta name="robots" content="noindex,nofollow">', false);
    }

    public function test_meta_desc_helper_keeps_whole_sentences(): void
    {
        $this->assertSame('Short text.', meta_desc('Short text.'));
        $out = meta_desc(str_repeat('This sentence is about forty characters. ', 6));
        $this->assertLessThanOrEqual(160, mb_strlen($out));
        $this->assertStringEndsWith('.', $out);
        $out = meta_desc(str_repeat('word ', 60));
        $this->assertLessThanOrEqual(160, mb_strlen($out));
        $this->assertStringEndsWith('…', $out);
    }
}
