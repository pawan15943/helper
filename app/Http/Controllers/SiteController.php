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
            'schema' => [[
                '@context' => 'https://schema.org', '@type' => 'WebSite',
                'name' => Setting::get('site_name', 'Helper'), 'inLanguage' => ['en', 'hi'],
                'description' => Setting::get('home_meta_desc', ''),
            ]],
        ];

        return view('home', compact('categories', 'featured', 'meta'));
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
            'schema' => $tool->schemaBlocks(),
        ];
        return view("tools.{$tool->view}", compact('tool', 'meta'));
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

    public function sitemap()
    {
        $base = rtrim(Setting::get('canonical_base') ?: url('/'), '/');
        $urls = collect([['/', 1.0]])
            ->merge(Tool::active()->get()->map(fn ($t) => ['/'.$t->slug, 0.9]))
            ->merge(Page::where('is_active', true)->get()->map(fn ($p) => ['/'.$p->slug, 0.3]))
            // service pages have one URL per language: list both, each pointing at its pair
            ->merge([['/services', 0.8, ['/services', '/hi/services']], ['/hi/services', 0.8, ['/services', '/hi/services']]])
            ->merge(Service::published()->get()->flatMap(fn ($s) => [
                ['/services/'.$s->slug, 0.8, $pair = ['/services/'.$s->slug, '/hi/services/'.$s->slug]],
                ['/hi/services/'.$s->slug, 0.8, $pair],
            ]));
        return response()->view('sitemap', compact('urls', 'base'))->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $base = rtrim(Setting::get('canonical_base') ?: url('/'), '/');
        return response("User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /visit\nSitemap: {$base}/sitemap.xml\n")
            ->header('Content-Type', 'text/plain');
    }
}
