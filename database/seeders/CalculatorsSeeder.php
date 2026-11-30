<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

/**
 * "Calculators" category and one page per calculator (EMI, SIP, FD, GST, age…). Each page has its own view in
 * resources/views/tools/<slug>.blade.php; the maths lives in public/js/tools/calc.js. Safe to re-run: rows that exist
 * are left as the admin edited them. Live: database/live-sql/2026-11-30_calculators.sql.
 */
class CalculatorsSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::firstOrCreate(['slug' => 'calc'], [
            'name_en' => 'Calculators', 'name_hi' => 'कैलकुलेटर', 'emoji' => '🧮', 'color' => '#34c759',
            'sort' => (int) Category::max('sort') + 1, 'is_active' => true,
        ]);
        $max = (int) Tool::max('sort');

        foreach ($this->tools() as $t) {
            if (Tool::where('slug', $t['slug'])->exists()) continue;
            $faq = array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $t['faq']);
            $schema = [
                ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $t['name_en'], 'url' => $t['slug'].'.html',
                    'applicationCategory' => 'FinanceApplication', 'operatingSystem' => 'Any', 'inLanguage' => ['en', 'hi'],
                    'description' => $t['meta_desc_en'], 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'],
                    'isPartOf' => ['@type' => 'WebSite', 'name' => 'Helper']],
                ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Helper', 'item' => 'index.html'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Calculators', 'item' => 'index.html#calc'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $t['name_en'], 'item' => $t['slug'].'.html']]],
                ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq],
            ];
            $about = fn ($l) => '<h2>'.$t['h2_'.$l].'</h2><p>'.$t['intro_'.$l].'</p>'
                .'<h3>'.($l === 'en' ? 'How it is worked out' : 'हिसाब कैसे होता है').'</h3><p>'.$t['how_'.$l].'</p>'
                .'<h3>'.($l === 'en' ? 'Frequently asked questions' : 'अक्सर पूछे जाने वाले सवाल').'</h3>'
                .implode('', array_map(fn ($q) => '<h4>'.e($q[0]).'</h4><p>'.e($q[1]).'</p>', $t['faq'.($l === 'en' ? '' : '_hi')]));
            Tool::create([
                'category_id' => $cat->id, 'slug' => $t['slug'], 'view' => $t['slug'], 'icon' => $t['icon'], 'color' => $t['color'],
                'name_en' => $t['name_en'], 'name_hi' => $t['name_hi'], 'menu_sub_en' => $t['sub_en'], 'menu_sub_hi' => $t['sub_hi'],
                'desc_en' => $t['desc_en'], 'desc_hi' => $t['desc_hi'], 'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => $this->fit($t['kw'], 255), 'meta_title_en' => $t['title_en'], 'meta_title_hi' => $t['title_hi'],
                'meta_desc_en' => $t['meta_desc_en'], 'meta_desc_hi' => $t['meta_desc_hi'], 'meta_keywords' => $t['meta_kw'],
                'about_en' => $about('en'), 'about_hi' => $about('hi'),
                'schema_json' => json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'sort' => ++$max, 'is_active' => true,
            ]);
        }
    }

    /** Keep whole words only, up to the column size (most important keywords are written first). */
    private function fit(string $s, int $max): string
    {
        if (mb_strlen($s) <= $max) return $s;
        $cut = mb_substr($s, 0, $max + 1);
        return rtrim(mb_substr($cut, 0, (int) mb_strrpos($cut, ' ')));
    }

    private function tools(): array
    {
        $loan = fn (string $what, string $whatHi) => [
            'how_en' => 'EMI = P × r × (1 + r)<sup>n</sup> ÷ ((1 + r)<sup>n</sup> − 1), where P is the '.$what.' amount, r is the monthly interest rate (yearly rate ÷ 12 ÷ 100) and n is the number of monthly instalments. In the early years most of the EMI goes to interest; later, most of it repays the loan. Open “Year-wise schedule” to see this year by year.',
            'how_hi' => 'EMI = P × r × (1 + r)<sup>n</sup> ÷ ((1 + r)<sup>n</sup> − 1), जहाँ P '.$whatHi.' की राशि है, r महीने की ब्याज दर (सालाना दर ÷ 12 ÷ 100) और n किस्तों की गिनती। शुरू के सालों में EMI का ज़्यादातर हिस्सा ब्याज में जाता है, बाद में लोन चुकाने में। “साल-दर-साल हिसाब” खोलकर हर साल का हिसाब देखें।',
        ];

        return [
            array_merge([
                'slug' => 'home-loan-emi-calculator', 'icon' => 'house', 'color' => '#0a84ff',
                'name_en' => 'Home Loan EMI Calculator', 'name_hi' => 'होम लोन EMI कैलकुलेटर',
                'sub_en' => 'Monthly EMI, interest, schedule', 'sub_hi' => 'मासिक EMI, ब्याज, पूरा हिसाब',
                'desc_en' => 'Find your home loan EMI, total interest and year-wise schedule', 'desc_hi' => 'होम लोन की EMI, कुल ब्याज और साल-दर-साल हिसाब जानें',
                'kw' => 'home loan emi calculator housing loan emi calculator house loan emi calculator home loan calculator india emi calculator for home loan home loan interest calculator home loan repayment schedule amortization होम लोन ईएमआई कैलकुलेटर घर का लोन किस्त कैलकुलेटर होम लोन कैलकुलेटर hindi',
                'title_en' => 'Home Loan EMI Calculator – Monthly EMI, Interest & Schedule | Helper',
                'title_hi' => 'होम लोन EMI कैलकुलेटर – मासिक EMI, ब्याज और पूरा हिसाब | Helper',
                'meta_desc_en' => 'Free home loan EMI calculator for India. Enter loan amount, interest rate and years to see your monthly EMI, total interest, total payment and a year-wise repayment schedule. Simple, in English and Hindi.',
                'meta_desc_hi' => 'फ्री होम लोन EMI कैलकुलेटर। लोन राशि, ब्याज दर और साल भरें और अपनी मासिक EMI, कुल ब्याज, कुल भुगतान और साल-दर-साल हिसाब देखें। आसान, हिंदी और अंग्रेज़ी में।',
                'meta_kw' => 'home loan emi calculator, housing loan emi calculator, home loan calculator, home loan interest calculator, होम लोन emi कैलकुलेटर',
                'h2_en' => 'Plan your home loan before you sign', 'h2_hi' => 'साइन करने से पहले होम लोन की योजना बनाएँ',
                'intro_en' => 'Type the loan amount, the bank’s interest rate and the number of years. You see the monthly EMI straight away, how much interest you pay in total, and a year-wise table of how the loan comes down. Try a shorter period or a lower rate to see how much interest you save.',
                'intro_hi' => 'लोन राशि, बैंक की ब्याज दर और सालों की संख्या भरें। आपको तुरंत हर महीने की EMI, कुल ब्याज और लोन कैसे घटेगा इसकी साल-दर-साल टेबल दिखेगी। कम साल या कम ब्याज दर डालकर देखें कि कितना ब्याज बचता है।',
                'faq' => [['How is home loan EMI calculated?', 'EMI = P × r × (1+r)^n ÷ ((1+r)^n − 1), with P the loan, r the monthly rate and n the months. This calculator does it for you.'], ['Does a longer loan period reduce my EMI?', 'Yes, the EMI goes down, but you pay much more interest in total. Compare 15, 20 and 25 years here.'], ['Is this the same as my bank’s EMI?', 'It is very close. Banks may add processing fees or insurance and the rate can change for floating-rate loans.']],
                'faq_hi' => [['होम लोन EMI कैसे निकलती है?', 'EMI = P × r × (1+r)^n ÷ ((1+r)^n − 1), जहाँ P लोन, r महीने की दर और n महीने हैं। यह कैलकुलेटर यह आपके लिए करता है।'], ['क्या लंबी अवधि से EMI कम होती है?', 'हाँ, EMI कम होती है, लेकिन कुल ब्याज बहुत ज़्यादा देना पड़ता है। यहाँ 15, 20 और 25 साल की तुलना करें।'], ['क्या यह बैंक की EMI जैसी ही है?', 'लगभग वैसी ही। बैंक प्रोसेसिंग फ़ीस या बीमा जोड़ सकते हैं और फ़्लोटिंग रेट वाले लोन की दर बदल सकती है।']],
            ], $loan('home loan', 'होम लोन')),

            array_merge([
                'slug' => 'emi-calculator', 'icon' => 'calculator', 'color' => '#5e5ce6',
                'name_en' => 'Loan EMI Calculator', 'name_hi' => 'लोन EMI कैलकुलेटर',
                'sub_en' => 'Any loan: bike, gold, business', 'sub_hi' => 'कोई भी लोन: बाइक, गोल्ड, बिज़नेस',
                'desc_en' => 'Work out the EMI and total interest of any loan', 'desc_hi' => 'किसी भी लोन की EMI और कुल ब्याज निकालें',
                'kw' => 'emi calculator loan emi calculator loan calculator emi calculation formula bike loan emi gold loan emi business loan emi education loan emi two wheeler loan ईएमआई कैलकुलेटर लोन की किस्त कैसे निकाले लोन कैलकुलेटर',
                'title_en' => 'EMI Calculator – Loan EMI for Any Loan, Free | Helper',
                'title_hi' => 'EMI कैलकुलेटर – किसी भी लोन की EMI निकालें, फ्री | Helper',
                'meta_desc_en' => 'Free loan EMI calculator. Find the monthly EMI, total interest and repayment schedule for a bike, gold, business, education or any other loan. Simple and quick, in English and Hindi.',
                'meta_desc_hi' => 'फ्री लोन EMI कैलकुलेटर। बाइक, गोल्ड, बिज़नेस, एजुकेशन या किसी भी लोन की मासिक EMI, कुल ब्याज और भुगतान का हिसाब जानें। आसान और तेज़, हिंदी और अंग्रेज़ी में।',
                'meta_kw' => 'emi calculator, loan emi calculator, loan calculator, bike loan emi calculator, gold loan emi calculator',
                'h2_en' => 'Know your EMI before you borrow', 'h2_hi' => 'उधार लेने से पहले EMI जान लें',
                'intro_en' => 'Enter how much you borrow, the yearly interest rate and how long you will repay. The calculator shows the monthly instalment, the total interest and the full amount you will pay back.',
                'intro_hi' => 'कितना उधार ले रहे हैं, सालाना ब्याज दर और कितने समय में चुकाएँगे, भरें। कैलकुलेटर हर महीने की किस्त, कुल ब्याज और कुल चुकाई जाने वाली रकम दिखाता है।',
                'faq' => [['What is EMI?', 'EMI (Equated Monthly Instalment) is the fixed amount you pay every month until the loan and its interest are fully paid.'], ['Can I use it for a gold or bike loan?', 'Yes. It works for any loan with a fixed monthly instalment. Just enter that loan’s amount, rate and period.']],
                'faq_hi' => [['EMI क्या है?', 'EMI (समान मासिक किस्त) वह तय रकम है जो लोन और ब्याज पूरा चुकने तक हर महीने देनी होती है।'], ['क्या गोल्ड या बाइक लोन के लिए चलेगा?', 'हाँ। तय मासिक किस्त वाले हर लोन के लिए चलता है। बस उस लोन की राशि, दर और अवधि भरें।']],
            ], $loan('loan', 'लोन')),

            array_merge([
                'slug' => 'car-loan-emi-calculator', 'icon' => 'car', 'color' => '#ff9500',
                'name_en' => 'Car Loan EMI Calculator', 'name_hi' => 'कार लोन EMI कैलकुलेटर',
                'sub_en' => 'New or used car loan EMI', 'sub_hi' => 'नई या पुरानी कार का लोन',
                'desc_en' => 'Find the monthly EMI and interest of a car loan', 'desc_hi' => 'कार लोन की मासिक EMI और ब्याज जानें',
                'kw' => 'car loan emi calculator car loan calculator auto loan emi vehicle loan emi calculator used car loan emi new car loan interest कार लोन ईएमआई कैलकुलेटर गाड़ी लोन किस्त',
                'title_en' => 'Car Loan EMI Calculator – Monthly EMI & Interest | Helper',
                'title_hi' => 'कार लोन EMI कैलकुलेटर – मासिक EMI और ब्याज | Helper',
                'meta_desc_en' => 'Free car loan EMI calculator. Enter the loan amount, interest rate and years to see the monthly EMI, total interest and repayment schedule for a new or used car.',
                'meta_desc_hi' => 'फ्री कार लोन EMI कैलकुलेटर। लोन राशि, ब्याज दर और साल भरकर नई या पुरानी कार की मासिक EMI, कुल ब्याज और भुगतान का हिसाब देखें।',
                'meta_kw' => 'car loan emi calculator, car loan calculator, vehicle loan emi calculator, auto loan emi',
                'h2_en' => 'Pick an EMI that fits your monthly budget', 'h2_hi' => 'अपने महीने के बजट में फ़िट EMI चुनें',
                'intro_en' => 'Enter the car loan amount (car price minus your down payment), the interest rate and the years. A bigger down payment or a shorter loan means less interest.',
                'intro_hi' => 'कार लोन की राशि (कार की कीमत में से डाउन पेमेंट घटाकर), ब्याज दर और साल भरें। ज़्यादा डाउन पेमेंट या कम अवधि मतलब कम ब्याज।',
                'faq' => [['How much car loan should I take?', 'A common rule: keep the car EMI under 10–15% of your monthly income and pay at least 20% as down payment.'], ['Are used car loans costlier?', 'Usually yes, the interest rate for a used car is higher than for a new one.']],
                'faq_hi' => [['कितना कार लोन लेना चाहिए?', 'आम नियम: कार की EMI महीने की आय के 10–15% से कम रखें और कम से कम 20% डाउन पेमेंट दें।'], ['क्या पुरानी कार का लोन महंगा होता है?', 'आम तौर पर हाँ, पुरानी कार के लोन की ब्याज दर नई कार से ज़्यादा होती है।']],
            ], $loan('car loan', 'कार लोन')),

            array_merge([
                'slug' => 'personal-loan-emi-calculator', 'icon' => 'wallet', 'color' => '#af52de',
                'name_en' => 'Personal Loan EMI Calculator', 'name_hi' => 'पर्सनल लोन EMI कैलकुलेटर',
                'sub_en' => 'EMI and total interest', 'sub_hi' => 'EMI और कुल ब्याज',
                'desc_en' => 'Check the EMI and total interest of a personal loan', 'desc_hi' => 'पर्सनल लोन की EMI और कुल ब्याज देखें',
                'kw' => 'personal loan emi calculator personal loan calculator personal loan interest calculator instant loan emi पर्सनल लोन ईएमआई कैलकुलेटर पर्सनल लोन ब्याज',
                'title_en' => 'Personal Loan EMI Calculator – EMI & Total Interest | Helper',
                'title_hi' => 'पर्सनल लोन EMI कैलकुलेटर – EMI और कुल ब्याज | Helper',
                'meta_desc_en' => 'Free personal loan EMI calculator. See the monthly EMI, total interest and full repayment of a personal loan before you apply. Easy to use, in English and Hindi.',
                'meta_desc_hi' => 'फ्री पर्सनल लोन EMI कैलकुलेटर। अप्लाई करने से पहले पर्सनल लोन की मासिक EMI, कुल ब्याज और कुल भुगतान देखें। आसान, हिंदी और अंग्रेज़ी में।',
                'meta_kw' => 'personal loan emi calculator, personal loan calculator, personal loan interest calculator',
                'h2_en' => 'See the real cost of a personal loan', 'h2_hi' => 'पर्सनल लोन की असली लागत देखें',
                'intro_en' => 'Personal loans have higher interest than home or car loans. Enter the amount, rate and years to see the EMI and how much extra you pay as interest.',
                'intro_hi' => 'पर्सनल लोन का ब्याज होम या कार लोन से ज़्यादा होता है। राशि, दर और साल भरकर EMI और ब्याज में दी जाने वाली अतिरिक्त रकम देखें।',
                'faq' => [['What interest rate do personal loans have?', 'Often between 10% and 24% a year, depending on your income, job and credit score.'], ['Can I close a personal loan early?', 'Usually yes, but many lenders charge a foreclosure fee. Ask your lender before you sign.']],
                'faq_hi' => [['पर्सनल लोन पर कितना ब्याज होता है?', 'अक्सर 10% से 24% सालाना, आपकी आय, नौकरी और क्रेडिट स्कोर के हिसाब से।'], ['क्या पर्सनल लोन जल्दी बंद कर सकते हैं?', 'आम तौर पर हाँ, लेकिन कई बैंक फ़ोरक्लोज़र फ़ीस लेते हैं। साइन करने से पहले पूछ लें।']],
            ], $loan('personal loan', 'पर्सनल लोन')),

            [
                'slug' => 'home-loan-eligibility-calculator', 'icon' => 'badge-check', 'color' => '#34c759',
                'name_en' => 'Home Loan Eligibility Calculator', 'name_hi' => 'होम लोन पात्रता कैलकुलेटर',
                'sub_en' => 'How much loan can I get', 'sub_hi' => 'कितना लोन मिल सकता है',
                'desc_en' => 'See how much home loan you may get from your income', 'desc_hi' => 'अपनी आय से जानें कितना होम लोन मिल सकता है',
                'kw' => 'home loan eligibility calculator how much home loan can i get home loan eligibility based on salary loan eligibility calculator foir housing loan eligibility होम लोन पात्रता कितना लोन मिलेगा सैलरी पर होम लोन',
                'title_en' => 'Home Loan Eligibility Calculator – How Much Loan Can I Get? | Helper',
                'title_hi' => 'होम लोन पात्रता कैलकुलेटर – मुझे कितना लोन मिलेगा? | Helper',
                'meta_desc_en' => 'Free home loan eligibility calculator. Enter your monthly income, current EMIs, interest rate and years to see the home loan amount you may get and the highest EMI you can pay.',
                'meta_desc_hi' => 'फ्री होम लोन पात्रता कैलकुलेटर। महीने की आय, चल रही EMI, ब्याज दर और साल भरकर जानें कि आपको कितना होम लोन मिल सकता है और कितनी EMI भर सकते हैं।',
                'meta_kw' => 'home loan eligibility calculator, home loan eligibility based on salary, loan eligibility calculator',
                'h2_en' => 'How much home loan can you get?', 'h2_hi' => 'आपको कितना होम लोन मिल सकता है?',
                'intro_en' => 'Banks let all your EMIs together use only a part of your monthly income — usually about half. This calculator takes that part, removes the EMIs you already pay, and works out the loan that EMI can repay.',
                'intro_hi' => 'बैंक आपकी सारी EMI मिलाकर आय का सिर्फ़ एक हिस्सा — आम तौर पर लगभग आधा — होने देते हैं। यह कैलकुलेटर वह हिस्सा लेता है, चल रही EMI घटाता है, और उस EMI से चुकने वाला लोन निकालता है।',
                'how_en' => 'Highest EMI = income × FOIR % − current EMIs. Loan = EMI × ((1 + r)<sup>n</sup> − 1) ÷ (r × (1 + r)<sup>n</sup>), with r the monthly rate and n the months. FOIR (fixed obligation to income ratio) is usually 40–60%.',
                'how_hi' => 'ज़्यादा से ज़्यादा EMI = आय × FOIR % − चल रही EMI। लोन = EMI × ((1 + r)<sup>n</sup> − 1) ÷ (r × (1 + r)<sup>n</sup>), जहाँ r महीने की दर और n महीने हैं। FOIR आम तौर पर 40–60% होता है।',
                'faq' => [['How can I get a bigger home loan?', 'Add a co-applicant’s income, close small loans, choose a longer period, or keep a good credit score.'], ['Will the bank give exactly this amount?', 'It is an estimate. Banks also check age, credit score, job and the property value.']],
                'faq_hi' => [['बड़ा होम लोन कैसे मिलेगा?', 'सह-आवेदक की आय जोड़ें, छोटे लोन बंद करें, लंबी अवधि चुनें, या अच्छा क्रेडिट स्कोर रखें।'], ['क्या बैंक बिल्कुल इतना ही देगा?', 'यह अंदाज़ा है। बैंक उम्र, क्रेडिट स्कोर, नौकरी और प्रॉपर्टी की कीमत भी देखते हैं।']],
            ],

            [
                'slug' => 'sip-calculator', 'icon' => 'trending-up', 'color' => '#34c759',
                'name_en' => 'SIP Calculator', 'name_hi' => 'SIP कैलकुलेटर',
                'sub_en' => 'Mutual fund SIP returns', 'sub_hi' => 'म्यूचुअल फ़ंड SIP रिटर्न',
                'desc_en' => 'See how much your monthly SIP can grow, with yearly step-up', 'desc_hi' => 'महीने की SIP कितनी बढ़ सकती है, स्टेप-अप के साथ',
                'kw' => 'sip calculator mutual fund sip calculator sip return calculator step up sip calculator monthly sip calculator sip investment calculator एसआईपी कैलकुलेटर म्यूचुअल फंड एसआईपी रिटर्न 5000 sip 10 years',
                'title_en' => 'SIP Calculator – Mutual Fund SIP Returns with Step-up | Helper',
                'title_hi' => 'SIP कैलकुलेटर – म्यूचुअल फ़ंड SIP रिटर्न, स्टेप-अप के साथ | Helper',
                'meta_desc_en' => 'Free SIP calculator. See how much a monthly SIP in mutual funds can grow, with total invested, estimated returns and year-wise growth. Add a yearly step-up too.',
                'meta_desc_hi' => 'फ्री SIP कैलकुलेटर। म्यूचुअल फ़ंड में महीने की SIP कितनी बढ़ सकती है, कुल निवेश, अनुमानित रिटर्न और साल-दर-साल बढ़त देखें। हर साल स्टेप-अप भी जोड़ें।',
                'meta_kw' => 'sip calculator, mutual fund sip calculator, step up sip calculator, sip return calculator',
                'h2_en' => 'Small monthly savings, big future money', 'h2_hi' => 'महीने की छोटी बचत, भविष्य की बड़ी रकम',
                'intro_en' => 'Enter how much you put in every month, the return you expect and for how many years. Add a yearly increase if you plan to raise your SIP as your income grows.',
                'intro_hi' => 'हर महीने कितना लगाएँगे, कितना रिटर्न उम्मीद है और कितने साल, भरें। आय बढ़ने के साथ SIP बढ़ाने का प्लान है तो हर साल की बढ़ोतरी भी डालें।',
                'how_en' => 'Each month’s amount grows at the monthly rate (yearly return ÷ 12) until the end. Money goes in at the start of each month, the way most SIP calculators count it. With step-up, the monthly amount rises by that % every 12 months.',
                'how_hi' => 'हर महीने की रकम आखिर तक महीने की दर (सालाना रिटर्न ÷ 12) से बढ़ती है। पैसा हर महीने की शुरुआत में लगता है, जैसा ज़्यादातर SIP कैलकुलेटर मानते हैं। स्टेप-अप में हर 12 महीने बाद रकम उतने % बढ़ती है।',
                'faq' => [['Is the SIP return guaranteed?', 'No. Mutual fund returns go up and down with the market. The result is only an estimate.'], ['What is a step-up SIP?', 'A SIP that you increase every year, for example by 10%. It can make a big difference over 15–20 years.']],
                'faq_hi' => [['क्या SIP रिटर्न की गारंटी है?', 'नहीं। म्यूचुअल फ़ंड का रिटर्न बाज़ार के साथ ऊपर-नीचे होता है। नतीजा सिर्फ़ अंदाज़ा है।'], ['स्टेप-अप SIP क्या है?', 'ऐसी SIP जिसे आप हर साल बढ़ाते हैं, जैसे 10%। 15–20 साल में इससे बहुत फ़र्क पड़ता है।']],
            ],

            [
                'slug' => 'lumpsum-calculator', 'icon' => 'piggy-bank', 'color' => '#30b0c7',
                'name_en' => 'Lumpsum Calculator', 'name_hi' => 'लंपसम (एकमुश्त) कैलकुलेटर',
                'sub_en' => 'One-time investment growth', 'sub_hi' => 'एक बार के निवेश की बढ़त',
                'desc_en' => 'See what a one-time investment can grow to', 'desc_hi' => 'एक बार का निवेश कितना बढ़ सकता है, देखें',
                'kw' => 'lumpsum calculator lump sum investment calculator mutual fund lumpsum calculator one time investment calculator लंपसम कैलकुलेटर एकमुश्त निवेश',
                'title_en' => 'Lumpsum Calculator – One-time Investment Returns | Helper',
                'title_hi' => 'लंपसम कैलकुलेटर – एकमुश्त निवेश का रिटर्न | Helper',
                'meta_desc_en' => 'Free lumpsum calculator. See how much a one-time investment in mutual funds or any scheme can grow to, with estimated returns and year-wise growth.',
                'meta_desc_hi' => 'फ्री लंपसम कैलकुलेटर। म्यूचुअल फ़ंड या किसी भी स्कीम में एक बार का निवेश कितना बढ़ सकता है, अनुमानित रिटर्न और साल-दर-साल बढ़त देखें।',
                'meta_kw' => 'lumpsum calculator, lump sum investment calculator, one time investment calculator',
                'h2_en' => 'Let one investment grow', 'h2_hi' => 'एक निवेश को बढ़ने दें',
                'intro_en' => 'Enter the amount you invest once, the return you expect each year and how long you keep it. The calculator shows the final value and how much of it is growth.',
                'intro_hi' => 'एक बार लगाई जाने वाली रकम, हर साल की उम्मीद वाला रिटर्न और कितने साल रखेंगे, भरें। कैलकुलेटर आखिरी रकम और उसमें कितनी बढ़त है, दिखाता है।',
                'how_en' => 'Value = amount × (1 + yearly return ÷ 100)<sup>years</sup>.', 'how_hi' => 'रकम = निवेश × (1 + सालाना रिटर्न ÷ 100)<sup>साल</sup>।',
                'faq' => [['SIP or lumpsum, which is better?', 'Lumpsum puts all money to work at once; SIP spreads it out and lowers the risk of investing at a high point.'], ['Is the return fixed?', 'Only for fixed schemes. Market-linked returns can be higher or lower.']],
                'faq_hi' => [['SIP या लंपसम, कौन बेहतर?', 'लंपसम में सारा पैसा एक साथ लगता है; SIP में धीरे-धीरे, जिससे ऊँचे भाव पर लगाने का जोखिम कम होता है।'], ['क्या रिटर्न तय है?', 'सिर्फ़ फ़िक्स्ड स्कीम में। बाज़ार से जुड़े रिटर्न कम-ज़्यादा हो सकते हैं।']],
            ],

            [
                'slug' => 'fd-calculator', 'icon' => 'landmark', 'color' => '#0a84ff',
                'name_en' => 'FD Calculator', 'name_hi' => 'FD कैलकुलेटर',
                'sub_en' => 'Fixed deposit maturity & interest', 'sub_hi' => 'फ़िक्स्ड डिपॉज़िट मैच्योरिटी',
                'desc_en' => 'Find the maturity amount and interest on a fixed deposit', 'desc_hi' => 'फ़िक्स्ड डिपॉज़िट की मैच्योरिटी रकम और ब्याज जानें',
                'kw' => 'fd calculator fixed deposit calculator fd interest calculator fd maturity calculator bank fd calculator post office fd calculator senior citizen fd एफडी कैलकुलेटर फिक्स्ड डिपॉजिट ब्याज कैलकुलेटर',
                'title_en' => 'FD Calculator – Fixed Deposit Maturity & Interest | Helper',
                'title_hi' => 'FD कैलकुलेटर – फ़िक्स्ड डिपॉज़िट मैच्योरिटी और ब्याज | Helper',
                'meta_desc_en' => 'Free FD calculator. Enter the deposit, interest rate and time to see the maturity amount and interest on a bank or post office fixed deposit, compounded quarterly or as you choose.',
                'meta_desc_hi' => 'फ्री FD कैलकुलेटर। जमा राशि, ब्याज दर और समय भरकर बैंक या पोस्ट ऑफ़िस FD की मैच्योरिटी रकम और ब्याज देखें — तिमाही या अपनी पसंद से।',
                'meta_kw' => 'fd calculator, fixed deposit calculator, fd interest calculator, fd maturity calculator',
                'h2_en' => 'Know what your FD will pay', 'h2_hi' => 'जानें आपकी FD पर कितना मिलेगा',
                'intro_en' => 'Enter the amount, the bank’s FD rate and the time in years and months. Most banks add interest every quarter, which is already chosen.',
                'intro_hi' => 'राशि, बैंक की FD दर और समय साल व महीनों में भरें। ज़्यादातर बैंक हर तिमाही ब्याज जोड़ते हैं, जो पहले से चुना है।',
                'how_en' => 'Maturity = P × (1 + r ÷ (100 × f))<sup>f × t</sup>, where f is how many times a year interest is added (4 for quarterly) and t is the time in years.',
                'how_hi' => 'मैच्योरिटी = P × (1 + r ÷ (100 × f))<sup>f × t</sup>, जहाँ f साल में कितनी बार ब्याज जुड़ता है (तिमाही के लिए 4) और t साल में समय।',
                'faq' => [['Is FD interest taxable?', 'Yes, it is added to your income. Banks deduct TDS if the yearly interest crosses the limit, unless you submit Form 15G/15H when eligible.'], ['Do senior citizens get more?', 'Most banks give senior citizens about 0.25–0.5% extra.']],
                'faq_hi' => [['क्या FD ब्याज पर टैक्स लगता है?', 'हाँ, यह आपकी आय में जुड़ता है। सालाना ब्याज सीमा से ज़्यादा हो तो बैंक TDS काटते हैं, जब तक आप योग्य होने पर फ़ॉर्म 15G/15H न दें।'], ['क्या वरिष्ठ नागरिकों को ज़्यादा मिलता है?', 'ज़्यादातर बैंक वरिष्ठ नागरिकों को लगभग 0.25–0.5% ज़्यादा देते हैं।']],
            ],

            [
                'slug' => 'rd-calculator', 'icon' => 'calendar-check', 'color' => '#ff9500',
                'name_en' => 'RD Calculator', 'name_hi' => 'RD कैलकुलेटर',
                'sub_en' => 'Recurring deposit maturity', 'sub_hi' => 'रेकरिंग डिपॉज़िट मैच्योरिटी',
                'desc_en' => 'Find the maturity amount of a recurring deposit', 'desc_hi' => 'रेकरिंग डिपॉज़िट की मैच्योरिटी रकम जानें',
                'kw' => 'rd calculator recurring deposit calculator post office rd calculator bank rd interest calculator rd maturity calculator आरडी कैलकुलेटर रेकरिंग डिपॉजिट पोस्ट ऑफिस आरडी',
                'title_en' => 'RD Calculator – Recurring Deposit Maturity (Bank & Post Office) | Helper',
                'title_hi' => 'RD कैलकुलेटर – रेकरिंग डिपॉज़िट मैच्योरिटी (बैंक व पोस्ट ऑफ़िस) | Helper',
                'meta_desc_en' => 'Free RD calculator. Enter your monthly deposit, interest rate and months to see the maturity amount and interest of a bank or post office recurring deposit.',
                'meta_desc_hi' => 'फ्री RD कैलकुलेटर। हर महीने की जमा, ब्याज दर और महीने भरकर बैंक या पोस्ट ऑफ़िस RD की मैच्योरिटी रकम और ब्याज देखें।',
                'meta_kw' => 'rd calculator, recurring deposit calculator, post office rd calculator, rd interest calculator',
                'h2_en' => 'Save a fixed amount every month', 'h2_hi' => 'हर महीने एक तय रकम बचाएँ',
                'intro_en' => 'In an RD you deposit the same amount every month. Enter that amount, the interest rate and the number of months to see what you get at the end.',
                'intro_hi' => 'RD में हर महीने एक जैसी रकम जमा होती है। वह रकम, ब्याज दर और महीनों की संख्या भरकर देखें कि आखिर में कितना मिलेगा।',
                'how_en' => 'Each instalment earns interest compounded every quarter for the months it stays in the account, and all of them are added together — the method banks and the post office use.',
                'how_hi' => 'हर किस्त जितने महीने खाते में रहती है, उतने समय तिमाही चक्रवृद्धि ब्याज कमाती है, और सबको जोड़ा जाता है — यही तरीका बैंक और पोस्ट ऑफ़िस अपनाते हैं।',
                'faq' => [['What if I miss an instalment?', 'Banks and the post office usually charge a small penalty for a late instalment.'], ['How long can an RD run?', 'Bank RDs run from 6 months to 10 years. Post office RD runs 5 years.']],
                'faq_hi' => [['किस्त छूट जाए तो?', 'बैंक और पोस्ट ऑफ़िस आम तौर पर देर से जमा पर थोड़ा जुर्माना लेते हैं।'], ['RD कितने समय की होती है?', 'बैंक RD 6 महीने से 10 साल तक। पोस्ट ऑफ़िस RD 5 साल की होती है।']],
            ],

            [
                'slug' => 'ppf-calculator', 'icon' => 'vault', 'color' => '#5856d6',
                'name_en' => 'PPF Calculator', 'name_hi' => 'PPF कैलकुलेटर',
                'sub_en' => 'Public Provident Fund maturity', 'sub_hi' => 'पब्लिक प्रोविडेंट फ़ंड',
                'desc_en' => 'See your tax-free PPF maturity amount', 'desc_hi' => 'अपनी टैक्स-फ़्री PPF मैच्योरिटी रकम देखें',
                'kw' => 'ppf calculator public provident fund calculator ppf interest calculator ppf maturity calculator ppf 15 years post office ppf पीपीएफ कैलकुलेटर पब्लिक प्रोविडेंट फंड',
                'title_en' => 'PPF Calculator – Public Provident Fund Maturity & Interest | Helper',
                'title_hi' => 'PPF कैलकुलेटर – पब्लिक प्रोविडेंट फ़ंड मैच्योरिटी और ब्याज | Helper',
                'meta_desc_en' => 'Free PPF calculator. Enter your yearly deposit, interest rate and years to see the tax-free maturity amount of your Public Provident Fund account, with year-wise balance.',
                'meta_desc_hi' => 'फ्री PPF कैलकुलेटर। हर साल की जमा, ब्याज दर और साल भरकर अपने PPF खाते की टैक्स-फ़्री मैच्योरिटी रकम और साल-दर-साल बैलेंस देखें।',
                'meta_kw' => 'ppf calculator, public provident fund calculator, ppf maturity calculator, ppf interest calculator',
                'h2_en' => 'Safe, tax-free savings with PPF', 'h2_hi' => 'PPF से सुरक्षित, टैक्स-फ़्री बचत',
                'intro_en' => 'PPF is a government savings scheme for 15 years. Enter how much you deposit each year (₹500 to ₹1.5 lakh) and see the maturity amount.',
                'intro_hi' => 'PPF 15 साल की सरकारी बचत योजना है। हर साल कितना जमा करेंगे (₹500 से ₹1.5 लाख) भरें और मैच्योरिटी रकम देखें।',
                'how_en' => 'Each year’s deposit is added at the start of the year and interest is added once a year: balance = (balance + deposit) × (1 + rate ÷ 100).',
                'how_hi' => 'हर साल की जमा साल की शुरुआत में जुड़ती है और ब्याज साल में एक बार: बैलेंस = (बैलेंस + जमा) × (1 + दर ÷ 100)।',
                'faq' => [['Is PPF tax-free?', 'Yes. The deposit can save tax under the old tax regime, and the interest and maturity are tax-free.'], ['Can I extend PPF after 15 years?', 'Yes, in blocks of 5 years, with or without new deposits.']],
                'faq_hi' => [['क्या PPF टैक्स-फ़्री है?', 'हाँ। पुरानी टैक्स व्यवस्था में जमा पर टैक्स बचता है, और ब्याज व मैच्योरिटी टैक्स-फ़्री हैं।'], ['क्या 15 साल बाद PPF बढ़ा सकते हैं?', 'हाँ, 5-5 साल के लिए, नई जमा के साथ या बिना।']],
            ],

            [
                'slug' => 'compound-interest-calculator', 'icon' => 'chart-line', 'color' => '#34c759',
                'name_en' => 'Compound Interest Calculator', 'name_hi' => 'चक्रवृद्धि ब्याज कैलकुलेटर',
                'sub_en' => 'Chakravriddhi byaj', 'sub_hi' => 'सालाना, तिमाही, मासिक',
                'desc_en' => 'Work out compound interest, added yearly to monthly', 'desc_hi' => 'चक्रवृद्धि ब्याज निकालें, सालाना से मासिक तक',
                'kw' => 'compound interest calculator compound interest formula chakravriddhi byaj calculator ci calculator quarterly compound interest monthly compound interest चक्रवृद्धि ब्याज कैलकुलेटर चक्रवृद्धि ब्याज कैसे निकाले',
                'title_en' => 'Compound Interest Calculator (Chakravriddhi Byaj) | Helper',
                'title_hi' => 'चक्रवृद्धि ब्याज कैलकुलेटर – सालाना, तिमाही, मासिक | Helper',
                'meta_desc_en' => 'Free compound interest calculator. Find the total amount and compound interest on any principal, with interest added yearly, half-yearly, quarterly or monthly, and a year-wise table.',
                'meta_desc_hi' => 'फ्री चक्रवृद्धि ब्याज कैलकुलेटर। किसी भी मूलधन पर कुल रकम और चक्रवृद्धि ब्याज निकालें — सालाना, छमाही, तिमाही या मासिक — साल-दर-साल टेबल के साथ।',
                'meta_kw' => 'compound interest calculator, chakravriddhi byaj, compound interest formula',
                'h2_en' => 'Interest on interest', 'h2_hi' => 'ब्याज पर ब्याज',
                'intro_en' => 'In compound interest, interest is added to the principal and the next interest is worked out on the bigger amount. The more often it is added, the more you earn.',
                'intro_hi' => 'चक्रवृद्धि ब्याज में ब्याज मूलधन में जुड़ता है और अगला ब्याज बढ़ी हुई रकम पर लगता है। जितनी बार जुड़ेगा, उतना ज़्यादा मिलेगा।',
                'how_en' => 'A = P × (1 + r ÷ (100 × n))<sup>n × t</sup>. Compound interest = A − P. Here n is how many times a year interest is added and t is the years.',
                'how_hi' => 'A = P × (1 + r ÷ (100 × n))<sup>n × t</sup>। चक्रवृद्धि ब्याज = A − P। यहाँ n साल में कितनी बार ब्याज जुड़ता है और t साल।',
                'faq' => [['What is the difference between simple and compound interest?', 'Simple interest is only on the principal. Compound interest is also on the interest already added, so it grows faster.'], ['What is quarterly compounding?', 'Interest is added every 3 months, 4 times a year, as in most bank FDs.']],
                'faq_hi' => [['साधारण और चक्रवृद्धि ब्याज में क्या फ़र्क है?', 'साधारण ब्याज सिर्फ़ मूलधन पर लगता है। चक्रवृद्धि ब्याज पहले जुड़े ब्याज पर भी लगता है, इसलिए तेज़ बढ़ता है।'], ['तिमाही चक्रवृद्धि क्या है?', 'हर 3 महीने में ब्याज जुड़ता है, साल में 4 बार, जैसे ज़्यादातर बैंक FD में।']],
            ],

            [
                'slug' => 'simple-interest-calculator', 'icon' => 'percent', 'color' => '#ff9500',
                'name_en' => 'Simple Interest Calculator', 'name_hi' => 'साधारण ब्याज कैलकुलेटर',
                'sub_en' => 'Also ₹ per hundred per month', 'sub_hi' => 'रुपये सैकड़ा महीना भी',
                'desc_en' => 'Simple interest in % a year or rupees per hundred a month', 'desc_hi' => 'साधारण ब्याज — % सालाना या रुपये सैकड़ा महीना',
                'kw' => 'simple interest calculator sadharan byaj calculator byaj calculator rupees per hundred interest 2 rupaye saikda byaj interest calculator monthly si calculator साधारण ब्याज कैलकुलेटर ब्याज कैलकुलेटर सैकड़ा ब्याज रुपये सैकड़ा महीना ब्याज कैसे निकाले',
                'title_en' => 'Simple Interest Calculator – % or ₹ per Hundred per Month (Byaj) | Helper',
                'title_hi' => 'ब्याज कैलकुलेटर – साधारण ब्याज, रुपये सैकड़ा महीना | Helper',
                'meta_desc_en' => 'Free simple interest (byaj) calculator. Find interest and total amount for any principal and time, with the rate in % per year or the local way in rupees per hundred per month.',
                'meta_desc_hi' => 'फ्री साधारण ब्याज कैलकुलेटर। किसी भी मूलधन और समय पर ब्याज और कुल रकम निकालें — दर % सालाना में या रुपये सैकड़ा महीना के हिसाब से।',
                'meta_kw' => 'simple interest calculator, byaj calculator, sadharan byaj, rupees per hundred interest calculator',
                'h2_en' => 'Byaj the easy way', 'h2_hi' => 'ब्याज आसानी से निकालें',
                'intro_en' => 'Choose how the rate is given: % per year, or rupees per ₹100 per month (“2 rupaye saikda”). Enter the amount and the time in years, months and days.',
                'intro_hi' => 'दर कैसे बताई गई है, चुनें: % सालाना, या रुपये सैकड़ा महीना (“2 रुपये सैकड़ा”)। रकम और समय साल, महीने और दिन में भरें।',
                'how_en' => 'Simple interest = principal × rate × time ÷ 100. For ₹ per ₹100 per month, time is counted in months; ₹1 per hundred per month is the same as 12% a year.',
                'how_hi' => 'साधारण ब्याज = मूलधन × दर × समय ÷ 100। रुपये सैकड़ा महीना में समय महीनों में गिना जाता है; ₹1 सैकड़ा महीना = 12% सालाना।',
                'faq' => [['What does “2 rupaye saikda” mean?', 'It means ₹2 interest on every ₹100 for each month, which is 24% a year.'], ['How are days counted?', 'Each day is counted as 1/30 of a month.']],
                'faq_hi' => [['“2 रुपये सैकड़ा” का मतलब क्या है?', 'हर ₹100 पर हर महीने ₹2 ब्याज, यानी 24% सालाना।'], ['दिन कैसे गिने जाते हैं?', 'हर दिन को महीने का 1/30 हिस्सा माना जाता है।']],
            ],

            [
                'slug' => 'gratuity-calculator', 'icon' => 'briefcase', 'color' => '#a2845e',
                'name_en' => 'Gratuity Calculator', 'name_hi' => 'ग्रेच्युटी कैलकुलेटर',
                'sub_en' => 'On leaving a job or retiring', 'sub_hi' => 'नौकरी छोड़ने या रिटायरमेंट पर',
                'desc_en' => 'Find the gratuity you get on leaving a job or retiring', 'desc_hi' => 'नौकरी छोड़ने या रिटायरमेंट पर ग्रेच्युटी जानें',
                'kw' => 'gratuity calculator gratuity formula gratuity calculation 15/26 gratuity after 5 years retirement gratuity calculator private employee gratuity ग्रेच्युटी कैलकुलेटर ग्रेच्युटी कैसे निकाले ग्रेच्युटी फॉर्मूला',
                'title_en' => 'Gratuity Calculator – Formula 15/26, Payment of Gratuity Act | Helper',
                'title_hi' => 'ग्रेच्युटी कैलकुलेटर – फ़ॉर्मूला 15/26, ग्रेच्युटी अधिनियम | Helper',
                'meta_desc_en' => 'Free gratuity calculator. Enter your last basic salary plus DA and years of service to see the gratuity under the Payment of Gratuity Act, with the 15/26 formula explained.',
                'meta_desc_hi' => 'फ्री ग्रेच्युटी कैलकुलेटर। आखिरी बेसिक सैलरी + DA और नौकरी के साल भरकर ग्रेच्युटी भुगतान अधिनियम के अनुसार ग्रेच्युटी देखें, 15/26 फ़ॉर्मूले के साथ।',
                'meta_kw' => 'gratuity calculator, gratuity formula, gratuity calculation, retirement gratuity',
                'h2_en' => 'Your reward for years of service', 'h2_hi' => 'सालों की नौकरी का इनाम',
                'intro_en' => 'Gratuity is a lump sum your employer pays when you leave after at least 5 years, or retire. Enter your last monthly basic pay plus DA and your years of service.',
                'intro_hi' => 'ग्रेच्युटी वह एकमुश्त रकम है जो कम से कम 5 साल बाद नौकरी छोड़ने या रिटायर होने पर नियोक्ता देता है। आखिरी महीने का बेसिक + DA और नौकरी के साल भरें।',
                'how_en' => 'Gratuity = 15 × last salary × years ÷ 26. A part year of 6 months or more counts as a full year. The legal limit is ₹20 lakh.',
                'how_hi' => 'ग्रेच्युटी = 15 × आखिरी सैलरी × साल ÷ 26। 6 महीने या ज़्यादा का हिस्सा पूरा साल गिना जाता है। कानूनी सीमा ₹20 लाख है।',
                'faq' => [['Why 15 and 26?', 'You get 15 days’ pay for each year of service, and a month is counted as 26 working days.'], ['Do I get gratuity before 5 years?', 'Usually not, except on death or disability.']],
                'faq_hi' => [['15 और 26 क्यों?', 'हर साल की नौकरी के लिए 15 दिन की सैलरी मिलती है, और महीने में 26 काम के दिन गिने जाते हैं।'], ['क्या 5 साल से पहले ग्रेच्युटी मिलती है?', 'आम तौर पर नहीं, सिवाय मृत्यु या विकलांगता के।']],
            ],

            [
                'slug' => 'gst-calculator', 'icon' => 'receipt', 'color' => '#ff3b30',
                'name_en' => 'GST Calculator', 'name_hi' => 'GST कैलकुलेटर',
                'sub_en' => 'Add or remove GST, CGST/SGST', 'sub_hi' => 'GST जोड़ें या निकालें',
                'desc_en' => 'Add GST to a price or take it out, with CGST and SGST', 'desc_hi' => 'कीमत में GST जोड़ें या निकालें, CGST और SGST के साथ',
                'kw' => 'gst calculator gst calculation online inclusive gst calculator exclusive gst reverse gst calculator gst 18 percent calculator cgst sgst calculator igst जीएसटी कैलकुलेटर जीएसटी कैसे निकाले 18 प्रतिशत जीएसटी',
                'title_en' => 'GST Calculator – Add or Remove GST, CGST & SGST | Helper',
                'title_hi' => 'GST कैलकुलेटर – GST जोड़ें या निकालें, CGST और SGST | Helper',
                'meta_desc_en' => 'Free GST calculator for India. Add GST to a price or remove GST from a GST-inclusive price at 3%, 5%, 12%, 18%, 28%, 40% or any rate, with the CGST and SGST split.',
                'meta_desc_hi' => 'फ्री GST कैलकुलेटर। किसी कीमत में GST जोड़ें या GST सहित कीमत से GST निकालें — 3%, 5%, 12%, 18%, 28%, 40% या कोई भी दर — CGST और SGST अलग-अलग।',
                'meta_kw' => 'gst calculator, gst calculation, reverse gst calculator, inclusive gst calculator, cgst sgst calculator',
                'h2_en' => 'GST in one tap', 'h2_hi' => 'एक टैप में GST',
                'intro_en' => 'Choose “Add GST” for a price before tax, or “Remove GST” when the price already includes GST. Pick the rate and you get the base price, CGST, SGST and total.',
                'intro_hi' => 'टैक्स से पहले की कीमत के लिए “GST जोड़ें” चुनें, या GST सहित कीमत हो तो “GST निकालें”। दर चुनें और मूल कीमत, CGST, SGST और कुल देखें।',
                'how_en' => 'Add: GST = price × rate ÷ 100. Remove: base price = price × 100 ÷ (100 + rate), GST = price − base price. Inside a state, half is CGST and half is SGST.',
                'how_hi' => 'जोड़ें: GST = कीमत × दर ÷ 100। निकालें: मूल कीमत = कीमत × 100 ÷ (100 + दर), GST = कीमत − मूल कीमत। राज्य के अंदर आधा CGST और आधा SGST।',
                'faq' => [['What are the GST rates?', 'Since September 2025 the main rates are 5% and 18%, with 40% for some luxury and sin goods, and 0.25% / 3% for a few items. 12% and 28% are kept here for older bills.'], ['When is IGST charged?', 'When goods or services are sold from one state to another; then the full rate is IGST.']],
                'faq_hi' => [['GST की दरें क्या हैं?', 'सितंबर 2025 से मुख्य दरें 5% और 18% हैं, कुछ लग्ज़री व हानिकारक वस्तुओं पर 40%, और कुछ चीज़ों पर 0.25% / 3%। पुराने बिलों के लिए 12% और 28% भी रखे गए हैं।'], ['IGST कब लगता है?', 'जब सामान या सेवा एक राज्य से दूसरे राज्य में बेची जाए; तब पूरी दर IGST होती है।']],
            ],

            [
                'slug' => 'percentage-calculator', 'icon' => 'percent', 'color' => '#0a84ff',
                'name_en' => 'Percentage Calculator', 'name_hi' => 'प्रतिशत कैलकुलेटर',
                'sub_en' => '% of, what %, increase', 'sub_hi' => 'का %, कितना %, बढ़ोतरी',
                'desc_en' => 'Percent of a number, what percent, and % change', 'desc_hi' => 'संख्या का प्रतिशत, कितना प्रतिशत, और % बदलाव',
                'kw' => 'percentage calculator percent calculator how to calculate percentage marks percentage calculator percentage increase calculator percentage decrease what percent of प्रतिशत कैलकुलेटर प्रतिशत कैसे निकाले परसेंटेज कैलकुलेटर नंबर का प्रतिशत',
                'title_en' => 'Percentage Calculator – % of a Number, What %, Increase | Helper',
                'title_hi' => 'प्रतिशत कैलकुलेटर – संख्या का %, कितना %, बढ़ोतरी | Helper',
                'meta_desc_en' => 'Free percentage calculator. Find X% of a number, what percent one number is of another (like marks percentage), and the percentage increase or decrease, with the formula shown.',
                'meta_desc_hi' => 'फ्री प्रतिशत कैलकुलेटर। किसी संख्या का X% निकालें, एक संख्या दूसरी का कितना प्रतिशत है (जैसे नंबरों का प्रतिशत), और प्रतिशत बढ़ोतरी या कमी — फ़ॉर्मूले के साथ।',
                'meta_kw' => 'percentage calculator, percent calculator, marks percentage calculator, percentage increase calculator',
                'h2_en' => 'Three percentage questions, one place', 'h2_hi' => 'प्रतिशत के तीन सवाल, एक जगह',
                'intro_en' => 'Pick what you want to find. “X is what % of Y” gives your marks percentage: type your marks and the total marks.',
                'intro_hi' => 'जो निकालना है, चुनें। “X, Y का कितना %” से नंबरों का प्रतिशत निकलता है: अपने नंबर और कुल नंबर भरें।',
                'how_en' => 'X% of Y = Y × X ÷ 100. X as % of Y = X ÷ Y × 100. % change = (new − old) ÷ old × 100.',
                'how_hi' => 'Y का X% = Y × X ÷ 100। X, Y का कितना % = X ÷ Y × 100। % बदलाव = (नई − पुरानी) ÷ पुरानी × 100।',
                'faq' => [['How do I find my marks percentage?', 'Choose “X is what % of Y”, enter your marks as X and total marks as Y.'], ['Is a 50% fall undone by a 50% rise?', 'No. 100 falls to 50, but 50 rising 50% is only 75.']],
                'faq_hi' => [['नंबरों का प्रतिशत कैसे निकालें?', '“X, Y का कितना %” चुनें, अपने नंबर X और कुल नंबर Y में भरें।'], ['क्या 50% गिरावट 50% बढ़ोतरी से पूरी होती है?', 'नहीं। 100 गिरकर 50 होता है, पर 50 में 50% बढ़ोतरी सिर्फ़ 75 है।']],
            ],

            [
                'slug' => 'discount-calculator', 'icon' => 'tag', 'color' => '#ff2d55',
                'name_en' => 'Discount Calculator', 'name_hi' => 'डिस्काउंट कैलकुलेटर',
                'sub_en' => 'Final price and savings', 'sub_hi' => 'असली कीमत और बचत',
                'desc_en' => 'Price after discount and how much you save', 'desc_hi' => 'छूट के बाद कीमत और आपकी बचत',
                'kw' => 'discount calculator sale price calculator percent off calculator discount percentage calculator extra discount calculator छूट कैलकुलेटर डिस्काउंट कैलकुलेटर छूट के बाद कीमत',
                'title_en' => 'Discount Calculator – Price After Discount & Savings | Helper',
                'title_hi' => 'डिस्काउंट कैलकुलेटर – छूट के बाद कीमत और बचत | Helper',
                'meta_desc_en' => 'Free discount calculator. Enter the price and discount % to see the final price and how much you save, also for “extra % off” offers on top of a discount.',
                'meta_desc_hi' => 'फ्री डिस्काउंट कैलकुलेटर। कीमत और छूट % भरकर असली कीमत और बचत देखें, “अतिरिक्त % छूट” वाले ऑफ़र के लिए भी।',
                'meta_kw' => 'discount calculator, sale price calculator, percent off calculator',
                'h2_en' => 'Know the real price of an offer', 'h2_hi' => 'ऑफ़र की असली कीमत जानें',
                'intro_en' => 'Enter the price and the discount. Add an extra discount if the shop offers one on top — the calculator shows the real total discount.',
                'intro_hi' => 'कीमत और छूट भरें। दुकान ऊपर से अतिरिक्त छूट दे रही हो तो वह भी डालें — कैलकुलेटर असली कुल छूट दिखाता है।',
                'how_en' => 'Final price = price × (1 − discount ÷ 100) × (1 − extra ÷ 100). You save = price − final price.',
                'how_hi' => 'असली कीमत = कीमत × (1 − छूट ÷ 100) × (1 − अतिरिक्त ÷ 100)। बचत = कीमत − असली कीमत।',
                'faq' => [['Is 50% + 20% off the same as 70% off?', 'No. It is 60% off in total, because the extra 20% is taken from the already reduced price.']],
                'faq_hi' => [['क्या 50% + 20% छूट, 70% छूट के बराबर है?', 'नहीं। कुल 60% छूट होती है, क्योंकि अतिरिक्त 20% पहले से घटी कीमत पर लगती है।']],
            ],

            [
                'slug' => 'age-calculator', 'icon' => 'cake', 'color' => '#ff9f0a',
                'name_en' => 'Age Calculator', 'name_hi' => 'आयु (उम्र) कैलकुलेटर',
                'sub_en' => 'Exact age on any date', 'sub_hi' => 'किसी भी तारीख पर सही उम्र',
                'desc_en' => 'Exact age in years, months and days on any date', 'desc_hi' => 'किसी भी तारीख पर उम्र साल, महीने और दिन में',
                'kw' => 'age calculator date of birth calculator age calculator by date of birth age as on date calculator age calculator for government job exam age limit calculator उम्र कैलकुलेटर आयु गणना जन्म तिथि से उम्र निकाले age kitni hai',
                'title_en' => 'Age Calculator – Age by Date of Birth as on Any Date | Helper',
                'title_hi' => 'आयु कैलकुलेटर – जन्म तिथि से किसी भी तारीख की उम्र | Helper',
                'meta_desc_en' => 'Free age calculator. Enter the date of birth and any date to get the exact age in years, months and days — handy for job and exam forms with a cut-off date. Also total days and next birthday.',
                'meta_desc_hi' => 'फ्री आयु कैलकुलेटर। जन्म तिथि और कोई भी तारीख भरकर सही उम्र साल, महीने और दिन में पाएँ — नौकरी और परीक्षा फ़ॉर्म की कट-ऑफ़ तारीख के लिए उपयोगी। कुल दिन और अगला जन्मदिन भी।',
                'meta_kw' => 'age calculator, age calculator by date of birth, age as on date calculator, age limit calculator',
                'h2_en' => 'Exact age for forms and exams', 'h2_hi' => 'फ़ॉर्म और परीक्षा के लिए सही उम्र',
                'intro_en' => 'Government job and exam notices ask for your age on a cut-off date. Enter your date of birth and that date to get the exact age in years, months and days.',
                'intro_hi' => 'सरकारी नौकरी और परीक्षा के विज्ञापन कट-ऑफ़ तारीख पर उम्र माँगते हैं। अपनी जन्म तिथि और वह तारीख भरकर सही उम्र साल, महीने और दिन में पाएँ।',
                'how_en' => 'Full years are counted first, then full months, then the remaining days, the same way as on official forms.',
                'how_hi' => 'पहले पूरे साल, फिर पूरे महीने, फिर बचे दिन गिने जाते हैं, बिल्कुल सरकारी फ़ॉर्म की तरह।',
                'faq' => [['Which date should I use for a job form?', 'Use the cut-off date written in the job or exam notice, often 1 January or 1 July.'], ['Is the date of birth date counted?', 'Age is complete on the birthday itself; on the day before you are one day short.']],
                'faq_hi' => [['नौकरी फ़ॉर्म के लिए कौन सी तारीख डालें?', 'नौकरी या परीक्षा के विज्ञापन में लिखी कट-ऑफ़ तारीख, अक्सर 1 जनवरी या 1 जुलाई।'], ['उम्र कब पूरी होती है?', 'जन्मदिन के दिन उम्र पूरी होती है; उससे एक दिन पहले एक दिन कम होता है।']],
            ],

            [
                'slug' => 'bmi-calculator', 'icon' => 'heart-pulse', 'color' => '#ff375f',
                'name_en' => 'BMI Calculator', 'name_hi' => 'BMI कैलकुलेटर',
                'sub_en' => 'Body mass index, healthy weight', 'sub_hi' => 'बॉडी मास इंडेक्स, सही वज़न',
                'desc_en' => 'Check your BMI and the healthy weight for your height', 'desc_hi' => 'अपना BMI और अपनी लंबाई के लिए सही वज़न देखें',
                'kw' => 'bmi calculator body mass index calculator bmi calculator in feet bmi calculator kg cm ideal weight calculator healthy weight for height बीएमआई कैलकुलेटर सही वजन कितना होना चाहिए लंबाई के हिसाब से वजन',
                'title_en' => 'BMI Calculator – Body Mass Index in Feet or cm | Helper',
                'title_hi' => 'BMI कैलकुलेटर – फ़ुट या सेमी में बॉडी मास इंडेक्स | Helper',
                'meta_desc_en' => 'Free BMI calculator. Enter weight in kg and height in feet-inches or cm to see your body mass index, whether it is healthy, and the healthy weight range for your height.',
                'meta_desc_hi' => 'फ्री BMI कैलकुलेटर। वज़न किलो में और लंबाई फ़ुट-इंच या सेमी में भरकर अपना BMI, वह सही है या नहीं, और अपनी लंबाई के लिए सही वज़न देखें।',
                'meta_kw' => 'bmi calculator, body mass index calculator, bmi calculator in feet, ideal weight calculator',
                'h2_en' => 'Is my weight right for my height?', 'h2_hi' => 'क्या मेरा वज़न मेरी लंबाई के हिसाब से सही है?',
                'intro_en' => 'Enter your weight and height. You see your BMI, what it means, and the weight range that is healthy for your height.',
                'intro_hi' => 'अपना वज़न और लंबाई भरें। आपको अपना BMI, उसका मतलब, और आपकी लंबाई के लिए सही वज़न दिखेगा।',
                'how_en' => 'BMI = weight in kg ÷ (height in metres)². WHO ranges: below 18.5 underweight, 18.5–24.9 healthy, 25–29.9 overweight, 30 and above obese.',
                'how_hi' => 'BMI = वज़न (किलो) ÷ (लंबाई मीटर में)²। WHO के अनुसार: 18.5 से कम कम वज़न, 18.5–24.9 सही, 25–29.9 ज़्यादा वज़न, 30 या ज़्यादा मोटापा।',
                'faq' => [['Is BMI right for everyone?', 'It is a rough guide. It does not tell muscle from fat and is not meant for children or pregnant women.'], ['What BMI is good for Indians?', 'Many Indian doctors suggest keeping BMI below 23.']],
                'faq_hi' => [['क्या BMI सबके लिए सही है?', 'यह एक मोटा अंदाज़ा है। यह मांसपेशी और चर्बी में फ़र्क नहीं करता और बच्चों या गर्भवती महिलाओं के लिए नहीं है।'], ['भारतीयों के लिए कितना BMI सही है?', 'कई भारतीय डॉक्टर BMI 23 से कम रखने की सलाह देते हैं।']],
            ],
        ];
    }
}
