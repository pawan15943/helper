<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\KnowsVisitor;
use App\Models\Category;
use App\Models\DailyStat;
use App\Models\Feedback;
use App\Models\Page;
use App\Models\PageView;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Tool;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class SiteController extends Controller
{
    use KnowsVisitor;

    public function home()
    {
        $categories = Category::active()->with(['tools' => fn ($q) => $q->where('is_active', true)])->get()
            ->filter(fn ($c) => $c->tools->isNotEmpty());
        $featured = Tool::active()->where('is_featured', true)->orderBy('featured_sort')->get();

        $meta = [
            'title_en' => Setting::get('home_meta_title', 'Helper'),
            'title_hi' => Setting::get('home_meta_title', 'Helper', 'hi'),
            'desc_en' => Setting::get('home_meta_desc', ''),
            'desc_hi' => Setting::get('home_meta_desc', '', 'hi'),
            'path' => '/',
            'schema' => $this->homeSchema($categories),
        ];

        return view('home', compact('categories', 'featured', 'meta'));
    }

    /** One site entity (@id) for the whole site, plus the list of tools, so search and AI tools read the site as a fact sheet. */
    private function homeSchema($categories): array
    {
        $base = site_base();
        $name = Setting::get('site_name', 'Helper');
        $org = array_filter([
            '@type' => 'Organization', '@id' => $base.'/#org', 'name' => $name, 'url' => $base.'/',
            'logo' => Setting::get('logo') ? asset(Setting::get('logo')) : asset('favicon.png'),
            'email' => ($e = Setting::get('contact_email')) && !str_contains($e, 'your-domain') ? $e : null,
            'areaServed' => ['@type' => 'Country', 'name' => 'India'],
        ]);
        $i = 0;
        $tools = $categories->flatMap(fn ($c) => $c->tools)->unique('id')->values()->map(fn ($t) => [
            '@type' => 'ListItem', 'position' => ++$i, 'name' => $t->name_en, 'url' => $base.'/'.$t->slug,
        ])->all();

        return [
            ['@context' => 'https://schema.org', '@graph' => [
                $org,
                [
                    '@type' => 'WebSite', '@id' => $base.'/#website', 'url' => $base.'/', 'name' => $name,
                    'description' => Setting::get('home_meta_desc', ''), 'inLanguage' => ['en-IN', 'hi-IN'],
                    'publisher' => ['@id' => $base.'/#org'],
                ],
                [
                    '@type' => 'ItemList', '@id' => $base.'/#tools', 'name' => 'Free online tools',
                    'numberOfItems' => count($tools), 'itemListElement' => $tools,
                ],
            ]],
        ];
    }

    public function tool(string $slug)
    {
        $tool = Tool::where('slug', $slug)->where('is_active', true)->first();
        if (!$tool) return $this->page($slug);
        abort_unless($tool->view && view()->exists("tools.{$tool->view}"), 404);

        $meta = [
            'title_en' => $tool->meta_title_en ?: $tool->name_en.' | '.Setting::get('site_name', 'Helper'),
            'title_hi' => $tool->meta_title_hi,
            'desc_en' => $tool->meta_desc_en, 'desc_hi' => $tool->meta_desc_hi,
            'keywords' => $tool->meta_keywords, 'image' => $tool->og_image,
            'path' => '/'.$tool->slug,
            'schema' => $this->toolSchema($tool),
        ];
        return view("tools.{$tool->view}", compact('tool', 'meta'));
    }

    /**
     * The admin's schema blocks, tied to the one site entity (#website / #org from the home page), with a breadcrumb
     * Home › Tool.
     */
    private function toolSchema(Tool $tool): array
    {
        $base = site_base();
        $blocks = array_values(array_filter($tool->schemaBlocks(), fn ($b) => is_array($b) && ($b['@type'] ?? null) !== 'BreadcrumbList'));
        foreach ($blocks as &$b) {
            if (in_array($b['@type'] ?? null, ['WebApplication', 'SoftwareApplication', 'WebPage'], true)) {
                $b['url'] = $base.'/'.$tool->slug;
                $b['isPartOf'] = ['@id' => $base.'/#website'];
                $b['publisher'] = ['@id' => $base.'/#org'];
            }
        }
        unset($b);

        // the category is only a #section of the home page, not its own URL, so Google gets Home › Tool
        $crumbs = [['Home', $base.'/'], [$tool->name_en, $base.'/'.$tool->slug]];
        $blocks[] = [
            '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs)),
        ];
        return $blocks;
    }

    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $site = Setting::get('site_name', 'Helper');
        $meta = [
            'title_en' => $page->title_en.' – '.$site,
            'title_hi' => $page->title_hi ? $page->title_hi.' – '.$site : null,
            'desc_en' => $page->meta_desc_en, 'desc_hi' => $page->meta_desc_hi,
            'path' => '/'.$page->slug,
        ];
        return view('page', compact('page', 'meta'));
    }

    /** /something.html from the old site → /something */
    public function legacy(string $slug)
    {
        return redirect($slug === 'index' ? '/' : '/'.$slug, 301);
    }

    /** Page keys we count: home, live tools and live pages. Anything else is counted as home. */
    private function knownPage(?string $page): string
    {
        $page = (string) $page;
        if ($page === 'services') return 'services';
        if (preg_match('#^services/([a-z0-9-]{1,100})$#', $page, $m)) {
            return Service::published()->where('slug', $m[1])->exists() ? $page : 'home';
        }
        if ($page === '' || $page === 'home' || !preg_match('/^[a-z0-9-]{1,120}$/', $page)) return 'home';
        $known = Tool::where('slug', $page)->where('is_active', true)->exists()
            || Page::where('slug', $page)->where('is_active', true)->exists();
        return $known ? $page : 'home';
    }

    /**
     * Honest counter. Every page load adds a view; a visitor is counted once per site, once per page and once per day.
     * Nothing is seeded or faked. If the database is down the page just hides the count.
     */
    public function visit(Request $r)
    {
        try {
            $page = $this->knownPage($r->query('page'));
            $today = now()->toDateString();
            $visitor = Visitor::firstOrCreate(['hash' => $this->visitorHash($r, $r->query('vid'))]);

            $day = DailyStat::firstOrCreate(['day' => $today]);
            if ((string) $visitor->last_day !== $today) {
                $visitor->forceFill(['last_day' => $today])->save();
                $day->increment('visitors');
            }
            $day->increment('views');

            $pv = PageView::firstOrCreate(['page' => $page]);
            $pv->increment('views');
            $seen = DB::table('page_visitors')->where('visitor_id', $visitor->id)->where('page', $page);
            $newOnPage = DB::table('page_visitors')->insertOrIgnore(['visitor_id' => $visitor->id, 'page' => $page, 'first_seen' => now(), 'last_day' => $today]) > 0;
            $newToday = $newOnPage || (clone $seen)->where(fn ($q) => $q->whereNull('last_day')->orWhere('last_day', '<', $today))->update(['last_day' => $today]) > 0;
            if ($newOnPage) $pv->increment('visitors');

            DB::table('page_daily_stats')->insertOrIgnore(['day' => $today, 'page' => $page]);
            $pd = DB::table('page_daily_stats')->where('day', $today)->where('page', $page);
            $pd->increment('views');
            if ($newToday) $pd->increment('visitors');

            if (Tool::where('slug', $page)->where('is_active', true)->increment('views')) {
                $day->increment('tool_uses');
            }
            if (str_starts_with($page, 'services/')) Service::where('slug', substr($page, 9))->increment('views');

            return response()->json([
                'success' => true,
                'page' => $page,
                'pageViews' => (int) $pv->views,
                'pageVisitors' => (int) $pv->visitors,
                'totalVisitors' => Visitor::count(),
                'totalViews' => (int) PageView::sum('views'),
            ])->header('Cache-Control', 'no-store');
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['success' => false])->header('Cache-Control', 'no-store');
        }
    }

    /** Signed token so only the browser that sent a 👍/👎 can add a comment to it. */
    private function feedbackToken(int $id): string
    {
        return hash_hmac('sha256', 'feedback:'.$id, config('app.key'));
    }

    /**
     * Step 1 of the feedback card: one tap on 👍 / 👎 saves it.
     * Step 2 (optional) sends `id` + `token` back with a comment and email.
     */
    public function feedback(Request $r)
    {
        $d = $r->validate([
            'page' => 'required|string|max:120',
            'page_title' => 'nullable|string|max:200',
            'lang' => 'nullable|in:en,hi',
            'helpful' => 'nullable|boolean',
            'comment' => 'nullable|string|max:1000',
            'email' => 'nullable|email:rfc|max:190',
            'vid' => 'nullable|string|max:64',
            'id' => 'nullable|integer',
            'token' => 'nullable|string|max:64',
        ]);

        // honeypot: real people never see or fill this field — pretend it worked
        if (filled($r->input('website'))) return response()->json(['success' => true]);

        $hash = $this->visitorHash($r, $d['vid'] ?? null);
        $key = 'feedback:'.$hash;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['success' => false, 'message' => 'Too many messages. Try again in a minute.'], 429);
        }
        RateLimiter::hit($key, 60);

        // step 2: add the comment / email to the answer saved a moment ago
        if (!empty($d['id'])) {
            abort_unless(hash_equals($this->feedbackToken((int) $d['id']), (string) ($d['token'] ?? '')), 403);
            $fb = Feedback::where('id', $d['id'])->where('created_at', '>=', now()->subHour())->firstOrFail();
            $fb->update(['comment' => $d['comment'] ?? null, 'email' => $d['email'] ?? null]);
            return response()->json(['success' => true, 'id' => $fb->id]);
        }

        if (!isset($d['helpful']) && blank($d['comment'] ?? null)) {
            return response()->json(['success' => false, 'message' => 'Choose 👍 or 👎.'], 422);
        }

        $fb = Feedback::create([
            'page' => $this->knownPage($d['page']),
            'page_title' => $d['page_title'] ?? null,
            'helpful' => $d['helpful'] ?? null,
            'comment' => $d['comment'] ?? null,
            'email' => $d['email'] ?? null,
            'lang' => $d['lang'] ?? app()->getLocale(),
            'device' => $this->device($r),
            'visitor_hash' => $hash,
        ]);
        return response()->json(['success' => true, 'id' => $fb->id, 'token' => $this->feedbackToken($fb->id)]);
    }

    /**
     * Every indexable URL, each with its language pair (hreflang) and last change date.
     * Tools and pages have one URL + ?lang=hi; e-Mitra services have /services/x + /hi/services/x. Both copies are listed.
     * Rows: [path, priority, [enPath, hiPath], lastmod]
     */
    public function sitemap()
    {
        $base = site_base();
        $both = fn (string $p, float $prio, $at) => [[$p, $prio, $pair = [$p, $p.'?lang=hi'], $at], [$p.'?lang=hi', $prio, $pair, $at]];
        $toolsAt = Tool::where('is_active', true)->max('updated_at');
        $services = Service::published()->get();

        $urls = collect($both('/', 1.0, $toolsAt))
            ->merge(Tool::active()->get()->flatMap(fn ($t) => $both('/'.$t->slug, 0.9, $t->updated_at)))
            ->merge(Page::where('is_active', true)->get()->flatMap(fn ($p) => $both('/'.$p->slug, 0.3, $p->updated_at)))
            ->merge([
                ['/services', 0.8, $pair = ['/services', '/hi/services'], $services->max('content_updated_at')],
                ['/hi/services', 0.8, $pair, $services->max('content_updated_at')],
            ])
            ->merge($services->flatMap(fn ($s) => [
                ['/services/'.$s->slug, 0.8, $pair = ['/services/'.$s->slug, '/hi/services/'.$s->slug], $s->content_updated_at ?? $s->updated_at],
                ['/hi/services/'.$s->slug, 0.8, $pair, $s->content_updated_at ?? $s->updated_at],
            ]));
        return response()->view('sitemap', compact('urls', 'base'))->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $base = site_base();
        return response("User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /visit\nDisallow: /feedback\nDisallow: /services/search\n\nSitemap: {$base}/sitemap.xml\n")
            ->header('Content-Type', 'text/plain');
    }

    /**
     * /llms.txt: a short Markdown fact sheet for AI answer engines (ChatGPT, Gemini, Perplexity): what the site is,
     * every live tool and e-Mitra guide with its link. Built from the database, so new tools show up on their own.
     */
    public function llms()
    {
        $base = site_base();
        $name = Setting::get('site_name', 'Helper');
        $lines = ["# {$name}", '', '> '.trim(Setting::get('home_meta_desc', '') ?: Setting::get('site_tagline', '')), ''];
        $lines[] = 'Free online tools in English and Hindi for CSC, e-Mitra and cyber cafe work and for anyone in India. No sign-up. Photo, PDF and print tools run inside the browser: files are not uploaded to the server.';
        if ($d = Setting::get('footer_disclaimer')) array_push($lines, '', $d);

        $categories = Category::active()->with(['tools' => fn ($q) => $q->where('is_active', true)->orderBy('sort')->orderBy('id')])->get();
        foreach ($categories->filter(fn ($c) => $c->tools->isNotEmpty()) as $c) {
            $lines[] = '';
            $lines[] = '## '.$c->name_en;
            $lines[] = '';
            foreach ($c->tools as $t) {
                $lines[] = "- [{$t->name_en}]({$base}/{$t->slug}): ".meta_desc($t->meta_desc_en ?: $t->desc_en ?? '', 200);
            }
        }

        $services = Service::published()->orderBy('sort')->orderBy('name_en')->get();
        if ($services->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## e-Mitra service guides (Rajasthan)';
            $lines[] = '';
            $lines[] = "- [All services]({$base}/services): documents, fees, time and steps. Hindi: {$base}/hi/services";
            foreach ($services as $s) {
                $lines[] = "- [{$s->name_en}]({$base}/services/{$s->slug}): ".meta_desc($s->meta_desc_en ?: $s->summary_en, 200);
            }
        }

        $pages = Page::where('is_active', true)->get();
        if ($pages->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## About';
            $lines[] = '';
            foreach ($pages as $p) $lines[] = "- [{$p->title_en}]({$base}/{$p->slug})";
        }

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
