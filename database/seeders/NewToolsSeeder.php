<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

/** Background Remover, Stamp Typing and Certificate Maker. Safe to re-run: existing rows are left as the admin edited them. */
class NewToolsSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn ($slug) => Category::where('slug', $slug)->value('id');
        $max = (int) Tool::max('sort');

        $tools = [
            [
                'slug' => 'background-remover', 'view' => 'background-remover', 'cat' => 'photo', 'icon' => 'scissors', 'color' => '#0a84ff',
                'name_en' => 'Background Remover', 'name_hi' => 'बैकग्राउंड रिमूवर',
                'menu_sub_en' => 'Senses, then removes it', 'menu_sub_hi' => 'पहले समझे, फिर हटाए',
                'desc_en' => 'Remove a photo background, or change it to white or blue', 'desc_hi' => 'फोटो का बैकग्राउंड हटाएँ, या सफ़ेद/नीला करें',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'background remove cutout transparent passport photo white blue बैकग्राउंड हटाएँ फोटो',
                'meta_title_en' => 'Background Remover Online – Remove Photo Background Free | Helper',
                'meta_title_hi' => 'बैकग्राउंड रिमूवर ऑनलाइन – फोटो का बैकग्राउंड फ्री हटाएँ | Helper',
                'meta_desc_en' => 'Free online photo background remover. Helper first senses the background, then removes it and lets you put white, blue or any colour. Works on your device, no upload.',
                'meta_desc_hi' => 'फ्री ऑनलाइन फोटो बैकग्राउंड रिमूवर। Helper पहले बैकग्राउंड को समझता है, फिर हटाकर सफ़ेद, नीला या कोई भी रंग लगाने देता है। आपके डिवाइस पर चलता है, अपलोड नहीं।',
                'meta_keywords' => 'background remover, remove photo background, passport photo background, white background photo, transparent png',
                'about_en' => '<h2>Remove a photo background in three steps</h2><p>Add a photo. Helper looks at its edges to find the background colour and tells you how plain it is. Then it removes the background and lets you place a new colour behind your subject.</p><h3>Two ways to remove</h3><ul><li><strong>Quick colour</strong> works instantly on plain backgrounds, like a photo taken against a wall.</li><li><strong>AI</strong> handles busy backgrounds. It downloads a model of about 40 MB the first time and then runs on your device.</li></ul><h3>Frequently asked questions</h3><h4>Is my photo uploaded?</h4><p>No. The photo is processed in your browser. Only the AI model is downloaded the first time.</p><h4>Which file type should I choose?</h4><p>PNG keeps a transparent background. JPG needs a colour behind the subject, so white is used if you choose nothing.</p>',
                'about_hi' => '<h2>तीन आसान क़दमों में फोटो का बैकग्राउंड हटाएँ</h2><p>फोटो डालें। Helper उसके किनारे देखकर बैकग्राउंड का रंग पहचानता है और बताता है कि वह कितना सादा है। फिर बैकग्राउंड हटाकर आपके विषय के पीछे नया रंग लगाने देता है।</p><h3>हटाने के दो तरीके</h3><ul><li><strong>क्विक कलर</strong> सादे बैकग्राउंड पर तुरंत चलता है, जैसे दीवार के सामने खींची फोटो।</li><li><strong>AI</strong> भरे हुए बैकग्राउंड को संभालता है। पहली बार लगभग 40 MB का मॉडल डाउनलोड होता है, फिर यह आपके डिवाइस पर ही चलता है।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मेरी फोटो अपलोड होती है?</h4><p>नहीं। फोटो आपके ब्राउज़र में ही प्रोसेस होती है। सिर्फ़ AI मॉडल पहली बार डाउनलोड होता है।</p><h4>कौन सी फ़ाइल चुनूँ?</h4><p>PNG में पारदर्शी बैकग्राउंड रहता है। JPG में विषय के पीछे रंग चाहिए, इसलिए कुछ न चुनने पर सफ़ेद लगता है।</p>',
                'faq' => [['Is my photo uploaded?', 'No. The photo is processed in your browser. Only the AI model is downloaded the first time.']],
            ],
            [
                'slug' => 'stamp-typing', 'view' => 'stamp-typing', 'cat' => 'type', 'icon' => 'stamp', 'color' => '#ff9500',
                'name_en' => 'Stamp Typing', 'name_hi' => 'स्टाम्प टाइपिंग',
                'menu_sub_en' => 'Kiraya Nama, affidavits, NOC', 'menu_sub_hi' => 'किरायानामा, शपथ पत्र, NOC',
                'desc_en' => 'Ready Hindi and English drafts: Kiraya Nama, affidavits and more', 'desc_hi' => 'तैयार हिंदी व English ड्राफ्ट: किरायानामा, शपथ पत्र और भी',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'stamp paper typing kiraya nama rent agreement affidavit shapath patra noc indemnity power of attorney स्टाम्प किरायानामा शपथ पत्र',
                'meta_title_en' => 'Stamp Typing – Kiraya Nama, Affidavit & e-Mitra Drafts in Hindi and English | Helper',
                'meta_title_hi' => 'स्टाम्प टाइपिंग – किरायानामा, शपथ पत्र व ई-मित्र ड्राफ्ट हिंदी और English में | Helper',
                'meta_desc_en' => 'Free stamp paper typing drafts for e-Mitra and CSC: rent agreement (Kiraya Nama), affidavits, self declaration, indemnity bond, power of attorney and NOC in Hindi and English. Fill details and print.',
                'meta_desc_hi' => 'ई-मित्र और CSC के लिए फ्री स्टाम्प टाइपिंग ड्राफ्ट: किरायानामा, शपथ पत्र, स्व-घोषणा, क्षतिपूर्ति बंधपत्र, मुख्तारनामा और NOC हिंदी व English में। जानकारी भरें और प्रिंट करें।',
                'meta_keywords' => 'stamp typing, kiraya nama, rent agreement format hindi, affidavit format, shapath patra, e-mitra stamp typing',
                'about_en' => '<h2>Stamp paper drafts for everyday e-Mitra work</h2><p>Choose a draft such as Kiraya Nama, a name change affidavit or a self declaration. Fill in the details and the document is written for you in Hindi, English, or both. You can edit the text, leave space for the stamp, and print on stamp paper.</p><h3>Drafts included</h3><ul><li>Rent Agreement (Kiraya Nama) and Rent Receipt</li><li>General, Name Change, Address, Date of Birth and Income affidavits</li><li>Self Declaration, Indemnity Bond, Power of Attorney and NOC</li></ul><h3>Frequently asked questions</h3><h4>Are these drafts legally valid?</h4><p>They are general sample drafts, not legal advice. Wording and stamp duty differ by state and purpose, so please check the final text with your advocate, notary or the office that will accept it.</p><h4>How do I print on stamp paper?</h4><p>Use the space-at-top setting if the stamp is printed on the paper, choose A4 and Scale 100 percent, and turn off headers and footers in the print window.</p>',
                'about_hi' => '<h2>रोज़ के ई-मित्र काम के लिए स्टाम्प पेपर ड्राफ्ट</h2><p>किरायानामा, नाम परिवर्तन शपथ पत्र या स्व-घोषणा जैसा ड्राफ्ट चुनें। जानकारी भरें, दस्तावेज़ हिंदी, English या दोनों में आपके लिए लिख दिया जाएगा। आप टेक्स्ट बदल सकते हैं, स्टाम्प के लिए जगह छोड़ सकते हैं और स्टाम्प पेपर पर प्रिंट कर सकते हैं।</p><h3>शामिल ड्राफ्ट</h3><ul><li>किरायानामा (रेंट एग्रीमेंट) और किराया रसीद</li><li>सामान्य, नाम परिवर्तन, पता, जन्म तिथि और आय शपथ पत्र</li><li>स्व-घोषणा, क्षतिपूर्ति बंधपत्र, मुख्तारनामा और NOC</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या ये ड्राफ्ट कानूनी रूप से मान्य हैं?</h4><p>ये सामान्य नमूना ड्राफ्ट हैं, कानूनी सलाह नहीं। शब्दावली और स्टाम्प शुल्क राज्य व उद्देश्य के अनुसार अलग होते हैं, इसलिए अंतिम पाठ अपने वकील, नोटरी या संबंधित कार्यालय से जँचवा लें।</p><h4>स्टाम्प पेपर पर प्रिंट कैसे करें?</h4><p>अगर स्टाम्प कागज़ पर पहले से छपा है तो ऊपर की जगह वाली सेटिंग इस्तेमाल करें, A4 और Scale 100 प्रतिशत चुनें और प्रिंट विंडो में हेडर-फ़ुटर बंद रखें।</p>',
                'faq' => [['Are these drafts legally valid?', 'They are general sample drafts, not legal advice. Please check the final text with your advocate, notary or the office that will accept it.']],
            ],
            [
                'slug' => 'certificate-maker', 'view' => 'certificate-maker', 'cat' => 'print', 'icon' => 'award', 'color' => '#5e5ce6',
                'name_en' => 'Certificate Maker', 'name_hi' => 'सर्टिफिकेट मेकर',
                'menu_sub_en' => 'Bulk names to one PDF', 'menu_sub_hi' => 'सारे नाम एक PDF में',
                'desc_en' => 'Make one or hundreds of certificates and download one PDF', 'desc_hi' => 'एक या सैकड़ों सर्टिफिकेट बनाएँ और एक PDF डाउनलोड करें',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'certificate maker bulk pdf participation appreciation course completion name list csv excel सर्टिफिकेट प्रमाण पत्र',
                'meta_title_en' => 'Certificate Maker – Bulk Certificates from Excel / CSV to One PDF | Helper',
                'meta_title_hi' => 'सर्टिफिकेट मेकर – Excel / CSV से बल्क सर्टिफिकेट, एक PDF में | Helper',
                'meta_desc_en' => 'Free certificate maker. Choose a design or upload your own picture, place text and signature, load names from Excel or CSV and download all certificates in one PDF for bulk printing.',
                'meta_desc_hi' => 'फ्री सर्टिफिकेट मेकर। डिज़ाइन चुनें या अपनी तस्वीर लगाएँ, टेक्स्ट व हस्ताक्षर रखें, Excel या CSV से नाम लें और बल्क प्रिंटिंग के लिए सारे सर्टिफिकेट एक PDF में डाउनलोड करें।',
                'meta_keywords' => 'certificate maker, bulk certificate generator, certificate from excel, participation certificate maker, certificate pdf',
                'about_en' => '<h2>Make certificates one by one or in bulk</h2><p>Pick a starting design or upload your own certificate picture. Place text, a logo and a signature where you want them. Then fill one certificate, or load a table of names and make every certificate at once in a single PDF, ready for bulk printing.</p><h3>How bulk works</h3><ul><li>Write details like <strong>{{Name}}</strong> or <strong>{{Date}}</strong> inside your text.</li><li>Make a table with the same names in its first row, one person per row.</li><li>Upload it as CSV or Excel, check the preview, and download the PDF.</li></ul><h3>Frequently asked questions</h3><h4>Is it really free?</h4><p>Yes. Please use it only for genuine and lawful certificates. Do not copy government, board or university certificates, seals or signatures, and do not sell the output as official documents.</p><h4>Are my names uploaded?</h4><p>No. Everything is drawn in your browser. Excel files need a one-time download of a small reader library.</p>',
                'about_hi' => '<h2>सर्टिफिकेट एक-एक करके या बल्क में बनाएँ</h2><p>शुरुआती डिज़ाइन चुनें या अपने सर्टिफिकेट की तस्वीर लगाएँ। टेक्स्ट, लोगो और हस्ताक्षर अपनी जगह रखें। फिर एक सर्टिफिकेट भरें, या नामों की टेबल लोड करके सारे सर्टिफिकेट एक साथ एक PDF में बनाएँ, जो बल्क प्रिंटिंग के लिए तैयार रहती है।</p><h3>बल्क कैसे चलता है</h3><ul><li>अपने टेक्स्ट में <strong>{{Name}}</strong> या <strong>{{Date}}</strong> जैसी जानकारी लिखें।</li><li>पहली पंक्ति में वही नाम रखकर टेबल बनाएँ, हर पंक्ति में एक व्यक्ति।</li><li>उसे CSV या Excel में अपलोड करें, प्रीव्यू देखें और PDF डाउनलोड करें।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या यह सच में मुफ़्त है?</h4><p>हाँ। कृपया इसे केवल असली व वैध सर्टिफिकेट के लिए इस्तेमाल करें। सरकारी, बोर्ड या विश्वविद्यालय के सर्टिफिकेट, मुहर या हस्ताक्षर की नक़ल न करें, और नतीजे को आधिकारिक दस्तावेज़ बताकर न बेचें।</p><h4>क्या मेरे नाम अपलोड होते हैं?</h4><p>नहीं। सब कुछ आपके ब्राउज़र में ही बनता है। Excel फ़ाइल के लिए एक छोटी रीडर लाइब्रेरी एक बार डाउनलोड होती है।</p>',
                'faq' => [['Is it really free?', 'Yes. Please use it only for genuine and lawful certificates. Do not copy government, board or university certificates, seals or signatures.']],
            ],
        ];

        foreach ($tools as $i => $t) {
            if (Tool::where('slug', $t['slug'])->exists()) continue;
            $faq = array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $t['faq']);
            $schema = [
                ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $t['name_en'], 'url' => $t['slug'].'.html',
                    'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'Any', 'inLanguage' => ['en', 'hi'],
                    'description' => $t['meta_desc_en'], 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'],
                    'isPartOf' => ['@type' => 'WebSite', 'name' => 'Helper']],
                ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Helper', 'item' => 'index.html'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $t['name_en'], 'item' => $t['slug'].'.html']]],
                ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq],
            ];
            Tool::create([
                'category_id' => $cat($t['cat']), 'slug' => $t['slug'], 'view' => $t['view'], 'icon' => $t['icon'], 'color' => $t['color'],
                'name_en' => $t['name_en'], 'name_hi' => $t['name_hi'], 'menu_sub_en' => $t['menu_sub_en'], 'menu_sub_hi' => $t['menu_sub_hi'],
                'desc_en' => $t['desc_en'], 'desc_hi' => $t['desc_hi'], 'badge_en' => $t['badge_en'], 'badge_hi' => $t['badge_hi'],
                'search_keywords' => $t['search_keywords'], 'meta_title_en' => $t['meta_title_en'], 'meta_title_hi' => $t['meta_title_hi'],
                'meta_desc_en' => $t['meta_desc_en'], 'meta_desc_hi' => $t['meta_desc_hi'], 'meta_keywords' => $t['meta_keywords'],
                'about_en' => $t['about_en'], 'about_hi' => $t['about_hi'],
                'schema_json' => json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'sort' => $max + $i + 1, 'is_active' => true,
            ]);
        }
    }
}
