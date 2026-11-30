<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private const COLORS = [
        'photo' => '#0a84ff', 'print' => '#5e5ce6', 'pdf' => '#ff3b30', 'type' => '#ff9500', 'video' => '#af52de',
    ];

    public function run(): void
    {
        $this->settings();
        $cats = $this->categories();
        $this->tools($cats);
        $this->call(TipsSeeder::class);
        $this->call(NewToolsSeeder::class);
        $this->call(CalculatorsSeeder::class);
        $this->pages();
        $this->menus();
        $this->call(ServicesSeeder::class); // e-Mitra sample services (drafts) + header link
        $this->superAdmin();
    }

    private function settings(): void
    {
        $rows = [
            // group, key, label, type, en, hi
            ['general', 'site_name', 'Site name', 'text', 'Helper', 'Helper'],
            ['general', 'logo', 'Logo (PNG, SVG or WebP, max 500 KB)', 'image', null, null],
            ['general', 'site_tagline', 'Tagline (shown under logo, footer)', 'text', 'Digital Toolkit for e-Mitra & CSC', 'e-Mitra व CSC के लिए डिजिटल टूलकिट'],
            ['general', 'contact_email', 'Contact email', 'email', 'hello@your-domain.com', null],
            ['general', 'phone', 'Phone', 'text', null, null],
            ['general', 'whatsapp', 'WhatsApp number (with country code, e.g. 919876543210)', 'text', null, null],
            ['general', 'address', 'Address', 'textarea', null, null],
            ['general', 'copyright', 'Copyright text', 'text', '© 2026 Helper. All rights reserved.', '© 2026 Helper. सर्वाधिकार सुरक्षित।'],
            ['general', 'footer_disclaimer', 'Footer disclaimer', 'textarea',
                'Helper is an independent, free toolkit. It is not linked with the Government of Rajasthan, e-Mitra or CSC. Always apply on the official portal.',
                'Helper एक स्वतंत्र, मुफ़्त टूलकिट है। इसका राजस्थान सरकार, e-Mitra या CSC से कोई संबंध नहीं है। आवेदन हमेशा आधिकारिक पोर्टल पर ही करें।'],
            ['general', 'show_visitor_count', 'Show visitor count on home (1 = yes, 0 = no)', 'text', '1', null],

            ['home', 'home_hero_title', 'Home: main heading', 'text', 'Everyday e-Mitra work, right on your phone.', 'e-Mitra के रोज़ के काम, आपके फ़ोन पर।'],
            ['home', 'home_hero_sub', 'Home: sub heading', 'textarea', 'Photo resize, passport photos, A4 print, PDF and Hindi typing. Free, no sign-up.', 'फोटो रिसाइज़, पासपोर्ट फोटो, A4 प्रिंट, PDF और हिंदी टाइपिंग। मुफ़्त, बिना लॉगिन।'],
            ['home', 'home_featured_title', 'Home: featured section title', 'text', 'Most used', 'सबसे ज़्यादा इस्तेमाल'],
            ['home', 'home_privacy_title', 'Home: privacy panel title', 'text', 'Your files stay with you', 'आपकी फ़ाइलें आपके पास रहती हैं'],
            ['home', 'home_privacy_sub', 'Home: privacy panel text', 'textarea', 'Photo, print and PDF tools work inside your browser.', 'फोटो, प्रिंट और PDF टूल्स आपके ब्राउज़र के अंदर ही काम करते हैं।'],
            ['home', 'home_fact1_title', 'Home: fact 1 title', 'text', 'No uploads', 'कोई अपलोड नहीं'],
            ['home', 'home_fact1_text', 'Home: fact 1 text', 'textarea', 'Your photos and PDFs are not sent to our servers.', 'आपकी फोटो और PDF हमारे सर्वर पर नहीं जातीं।'],
            ['home', 'home_fact2_title', 'Home: fact 2 title', 'text', 'Works fully on mobile', 'फ़ोन पर पूरा काम'],
            ['home', 'home_fact2_text', 'Home: fact 2 text', 'textarea', 'Open, use and download every tool from your phone.', 'हर टूल फ़ोन से खोलें, चलाएँ और डाउनलोड करें।'],
            ['home', 'home_fact3_title', 'Home: fact 3 title', 'text', 'Hindi typing is online', 'हिंदी टाइपिंग ऑनलाइन है'],
            ['home', 'home_fact3_text', 'Home: fact 3 text', 'textarea', 'Typed text is sent to Google to give suggestions. Do not type private details.', 'सुझाव देने के लिए आपका टाइप किया टेक्स्ट Google को भेजा जाता है। निजी जानकारी न लिखें।'],

            ['seo', 'home_meta_title', 'Home: SEO title', 'text',
                'Helper – Free e-Mitra & CSC Tools: Photo Resize, Passport Photo, A4 Print, PDF, Hindi Typing',
                'Helper – e-Mitra व CSC के मुफ़्त टूल्स: फोटो रिसाइज़, पासपोर्ट फोटो, A4 प्रिंट, PDF, हिंदी टाइपिंग'],
            ['seo', 'home_meta_desc', 'Home: SEO description', 'textarea',
                'Free tools for e-Mitra and CSC centres. Resize photo and signature to exact KB, make passport photos, print ID cards on A4, compress PDFs and type in Hindi. Works on your phone.',
                'e-Mitra और CSC के लिए मुफ़्त टूल्स: फोटो व सिग्नेचर का सही KB साइज़, पासपोर्ट फोटो, A4 पर आईडी कार्ड, PDF कम्प्रेस और हिंदी टाइपिंग। फ़ोन पर भी चलता है।'],
            ['seo', 'og_image', 'Default share image (URL)', 'url', null, null],
            ['seo', 'canonical_base', 'Public site URL (for canonical links, e.g. https://your-domain.com)', 'url', null, null],

            ['code', 'head_code', 'Code before </head> (analytics, verification tags)', 'textarea', null, null],
            ['code', 'footer_code', 'Code before </body>', 'textarea', null, null],
        ];
        foreach ($rows as $i => [$g, $k, $l, $t, $en, $hi]) {
            Setting::updateOrCreate(['key' => $k], [
                'group' => $g, 'label' => $l, 'type' => $t, 'value_en' => $en, 'value_hi' => $hi, 'sort' => $i,
            ]);
        }
    }

    private function categories(): array
    {
        $defs = [
            ['photo', 'Photo', 'फोटो', '📸'],
            ['print', 'Print', 'प्रिंट', '🖨️'],
            ['pdf', 'PDF', 'PDF', '📄'],
            ['type', 'Typing & video', 'टाइपिंग व वीडियो', '⌨️'],
        ];
        $out = [];
        foreach ($defs as $i => [$slug, $en, $hi, $emoji]) {
            $out[$slug] = Category::updateOrCreate(['slug' => $slug], [
                'name_en' => $en, 'name_hi' => $hi, 'emoji' => $emoji, 'color' => self::COLORS[$slug], 'sort' => $i + 1,
            ]);
        }
        return $out;
    }

    private function tools(array $cats): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/data/tools.json'), true);
        foreach ($data['tools'] as $t) {
            $tile = $data['tiles'][$t['slug']] ?? null;
            $row = $t;
            unset($row['category']);
            $row['category_id'] = $cats[$t['category']]->id;
            $row['color'] = self::COLORS[$t['color']] ?? self::COLORS[$t['category']];
            if ($tile) {
                $row += [
                    'tile_title_en' => $tile['tile_title_en'], 'tile_title_hi' => $tile['tile_title_hi'],
                    'tile_desc_en' => $tile['tile_desc_en'], 'tile_desc_hi' => $tile['tile_desc_hi'],
                    'is_featured' => true, 'featured_sort' => $tile['sort'],
                ];
            }
            Tool::updateOrCreate(['slug' => $t['slug']], $row);
        }
    }

    private function pages(): void
    {
        foreach (json_decode(file_get_contents(__DIR__.'/data/pages.json'), true) as $p) {
            Page::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }

    private function menus(): void
    {
        if (MenuItem::count()) return;
        $mk = fn (array $a) => MenuItem::create($a);

        $mk(['location' => 'header', 'type' => 'link', 'label_en' => 'Home', 'label_hi' => 'होम', 'url' => '/', 'sort' => 1]);
        $mk(['location' => 'header', 'type' => 'tools', 'label_en' => 'Explore Tools', 'label_hi' => 'सभी टूल्स', 'sort' => 2]);
        $more = $mk(['location' => 'header', 'type' => 'dropdown', 'label_en' => 'More', 'label_hi' => 'और', 'sort' => 3]);
        $mk(['location' => 'header', 'parent_id' => $more->id, 'label_en' => 'Privacy', 'label_hi' => 'प्राइवेसी', 'url' => '/privacy', 'sort' => 1]);
        $mk(['location' => 'header', 'parent_id' => $more->id, 'label_en' => 'Terms of use', 'label_hi' => 'नियम व शर्तें', 'url' => '/terms', 'sort' => 2]);

        $mk(['location' => 'footer', 'label_en' => 'Privacy', 'label_hi' => 'प्राइवेसी', 'url' => '/privacy', 'sort' => 1]);
        $mk(['location' => 'footer', 'label_en' => 'Terms of use', 'label_hi' => 'नियम व शर्तें', 'url' => '/terms', 'sort' => 2]);

        $mk(['location' => 'tabbar', 'label_en' => 'Home', 'label_hi' => 'होम', 'url' => '/', 'icon' => 'house', 'sort' => 1]);
        $mk(['location' => 'tabbar', 'type' => 'tools', 'label_en' => 'Tools', 'label_hi' => 'टूल्स', 'icon' => 'layout-grid', 'sort' => 2]);
        $mk(['location' => 'tabbar', 'label_en' => 'PDF', 'label_hi' => 'PDF', 'url' => '/#pdf', 'icon' => 'file-text', 'sort' => 3]);
        $mk(['location' => 'tabbar', 'label_en' => 'Hindi', 'label_hi' => 'हिंदी', 'url' => '/english-to-hindi-typing', 'icon' => 'keyboard', 'sort' => 4]);
    }

    private function superAdmin(): void
    {
        if (User::where('role', 'superadmin')->exists()) return;
        $email = env('SUPERADMIN_EMAIL', 'superadmin@helper.local');
        $pass = env('SUPERADMIN_PASSWORD') ?: Str::password(14, symbols: false);
        User::updateOrCreate(['email' => $email], [
            'name' => 'Super Admin', 'password' => Hash::make($pass), 'role' => 'superadmin',
        ]);
        $this->command?->warn("Superadmin created → email: {$email}  password: {$pass}  (change it after first login)");
    }
}
