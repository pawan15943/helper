<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\KnowsVisitor;
use App\Models\Question;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Support\Hinglish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/** e-Mitra service guide: list + search, one page per service and language, and the "Ask a question" box. */
class ServiceController extends Controller
{
    use KnowsVisitor;

    /** Signed-in admins also see drafts (marked "Draft"), so they can check pages before publishing. */
    private function isAdmin(Request $r): bool
    {
        return in_array($r->user()?->role, ['admin', 'superadmin'], true);
    }

    private function visible(Request $r)
    {
        return $this->isAdmin($r) ? Service::query() : Service::published();
    }

    public function index(Request $r)
    {
        $q = trim((string) $r->query('q'));
        $admin = $this->isAdmin($r);
        $categories = ServiceCategory::active()->with(['services' => fn ($s) => $admin ? $s : $s->published()])->get()
            ->filter(fn ($c) => $c->services->isNotEmpty());
        $loose = $this->visible($r)->whereNull('service_category_id')->orderBy('sort')->orderBy('name_en')->get();
        $matches = $q === '' ? null : $this->search($r, $q)->pluck('id')->all();
        $site = Setting::get('site_name', 'Helper');

        $meta = [
            'title_en' => 'e-Mitra services: documents, fees and steps – '.$site,
            'title_hi' => 'ई-मित्र सेवाएँ: दस्तावेज़, फीस और प्रक्रिया – '.$site,
            'desc_en' => 'Simple guides to Rajasthan e-Mitra services in Hindi and English: required documents, fees, processing time and how to apply.',
            'desc_hi' => 'राजस्थान की ई-मित्र सेवाओं की आसान जानकारी हिंदी और अंग्रेज़ी में: ज़रूरी दस्तावेज़, फीस, समय और आवेदन का तरीका।',
            'path' => '/services',
            'alternates' => ['en' => '/services', 'hi' => '/hi/services'],
            'page_key' => 'services',
        ];
        return response()->view('services.index', compact('categories', 'loose', 'q', 'matches', 'meta', 'admin'))
            ->header('Cache-Control', 'no-cache, private');
    }

    /** ids of matching services, for the live search on the list page */
    public function searchJson(Request $r)
    {
        $q = mb_substr(trim((string) $r->query('q')), 0, 100);
        return response()->json(['ids' => $q === '' ? null : $this->search($r, $q)->pluck('id')]);
    }

    private function search(Request $r, string $q)
    {
        return $this->visible($r)->get(['id', 'name_en', 'name_hi', 'search_text'])->filter(
            fn ($s) => Hinglish::matches($q, (string) $s->search_text)
                || str_contains(mb_strtolower($s->name_en.' '.$s->name_hi), mb_strtolower($q))
        )->values();
    }

    public function show(Request $r, string $slug)
    {
        $s = Service::with(['category', 'sections', 'videos' => fn ($v) => $v->where('status', 'approved'),
            'answers' => fn ($a) => $a->where('is_published', true)])->where('slug', $slug)->firstOrFail();
        // drafts are visible only to signed-in admins (with a banner), so they can check a page before publishing
        $preview = !$s->isPublished();
        abort_if($preview && !in_array($r->user()?->role, ['admin', 'superadmin'], true), 404);

        $lang = app()->getLocale();
        $site = Setting::get('site_name', 'Helper');
        $base = rtrim(Setting::get('canonical_base') ?: url('/'), '/');
        $listUrl = $lang === 'hi' ? '/hi/services' : '/services';

        $schema = [[
            '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $lang === 'hi' ? 'होम' : 'Home', 'item' => $base.'/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $lang === 'hi' ? 'ई-मित्र सेवाएँ' : 'e-Mitra services', 'item' => $base.$listUrl],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $s->t('name'), 'item' => $base.($lang === 'hi' ? '/hi' : '').'/services/'.$s->slug],
            ],
        ], array_filter([
            '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $s->t('name'), 'inLanguage' => $lang,
            'dateModified' => $s->content_updated_at?->toAtomString(),
            'isBasedOn' => $s->official_url ?: null,
        ])];
        if ($s->answers->isNotEmpty()) {
            $schema[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $s->answers->map(fn ($a) => [
                '@type' => 'Question', 'name' => $a->t('question'),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a->t('answer')],
            ])->all()];
        }

        $meta = [
            'title_en' => $s->name_en.': documents, fees, how to apply – '.$site,
            'title_hi' => ($s->name_hi ?: $s->name_en).': दस्तावेज़, फीस, आवेदन – '.$site,
            'desc_en' => $s->meta_desc_en ?: mb_strimwidth((string) $s->summary_en, 0, 160, '…'),
            'desc_hi' => $s->meta_desc_hi ?: mb_strimwidth((string) ($s->summary_hi ?: $s->summary_en), 0, 160, '…'),
            'path' => '/services/'.$s->slug,
            'alternates' => ['en' => '/services/'.$s->slug, 'hi' => '/hi/services/'.$s->slug],
            'page_key' => 'services/'.$s->slug,
            'schema' => $preview ? [] : $schema,
        ];
        $related = Service::published()->where('id', '!=', $s->id)
            ->when($s->service_category_id, fn ($q) => $q->where('service_category_id', $s->service_category_id))
            ->orderBy('sort')->limit(6)->get();

        $response = response()->view('services.show', ['service' => $s, 'meta' => $meta, 'preview' => $preview, 'related' => $related, 'listUrl' => $listUrl]);
        return $preview ? $response->header('X-Robots-Tag', 'noindex') : $response;
    }

    /** "Ask a question about this service" — saved for the admin, who answers it as a FAQ on the page. */
    public function ask(Request $r, string $slug)
    {
        $s = Service::published()->where('slug', $slug)->firstOrFail();
        $d = $r->validate([
            'body' => 'required|string|min:8|max:1000',
            'email' => 'nullable|email:rfc|max:190',
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9 +()-]{8,20}$/'],
            'lang' => 'nullable|in:en,hi',
            'vid' => 'nullable|string|max:64',
        ], [
            'body.min' => 'Please write a little more. / थोड़ा और लिखें।',
            'phone.regex' => 'Phone number looks wrong. / फ़ोन नंबर सही नहीं लगता।',
        ]);

        // honeypot: real people never see or fill this field — pretend it worked
        if (filled($r->input('website'))) return response()->json(['success' => true]);

        $hash = $this->visitorHash($r, $d['vid'] ?? null);
        foreach ([['ask-m:', 3, 60], ['ask-d:', 20, 86400]] as [$prefix, $max, $decay]) {
            if (RateLimiter::tooManyAttempts($prefix.$hash, $max)) {
                return response()->json(['success' => false, 'message' => 'Too many questions. Please try again later. / बहुत सारे सवाल। थोड़ी देर बाद कोशिश करें।'], 429);
            }
        }
        RateLimiter::hit('ask-m:'.$hash, 60);
        RateLimiter::hit('ask-d:'.$hash, 86400);

        Question::create([
            'service_id' => $s->id,
            'body' => trim($d['body']),
            'lang' => $d['lang'] ?? app()->getLocale(),
            'email' => $d['email'] ?? null,
            'phone' => $d['phone'] ?? null,
            'visitor_hash' => $hash,
            'device' => $this->device($r),
        ]);
        return response()->json(['success' => true]);
    }
}
