<?php

namespace Database\Seeders;

use App\Models\GlossaryTerm;
use App\Models\MenuItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

/**
 * Phase 7 starter data: two categories, glossary terms and four SAMPLE services.
 * The samples are drafts marked "needs review": general guidance only, no fees or timelines guessed.
 * An admin must check them against the official source before publishing. Safe to run again.
 */
class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $cert = ServiceCategory::firstOrCreate(['slug' => 'certificates'], ['name_en' => 'Certificates', 'name_hi' => 'प्रमाण पत्र', 'icon' => 'file-badge', 'color' => '#0a84ff', 'sort' => 1]);
        $id = ServiceCategory::firstOrCreate(['slug' => 'identity-family'], ['name_en' => 'Identity and family', 'name_hi' => 'पहचान और परिवार', 'icon' => 'id-card', 'color' => '#5e5ce6', 'sort' => 2]);
        // banner art + one line (only where the admin has not set them)
        foreach ([[$cert, 'img/services/certificates.svg', 'Income, domicile, caste and other certificates for jobs, admissions and schemes.', 'नौकरी, दाख़िले और योजनाओं के लिए आय, मूल निवास, जाति और दूसरे प्रमाण पत्र।'],
                  [$id, 'img/services/identity.svg', 'Family ID and identity services that most state schemes need first.', 'परिवार की पहचान से जुड़ी सेवाएँ, जिनकी ज़्यादातर योजनाओं में सबसे पहले ज़रूरत होती है।']] as [$c, $art, $en, $hi]) {
            $c->forceFill(['banner' => $c->banner ?: $art, 'desc_en' => $c->desc_en ?: $en, 'desc_hi' => $c->desc_hi ?: $hi])->save();
        }

        foreach ([
            ['Income certificate', 'आय प्रमाण पत्र', 'आमदनी प्रमाण पत्र'],
            ['Domicile certificate', 'मूल निवास प्रमाण पत्र', 'निवास पत्र, डोमिसाइल'],
            ['Caste certificate', 'जाति प्रमाण पत्र', 'कास्ट सर्टिफिकेट'],
            ['Jan Aadhaar', 'जन आधार', 'जनआधार, जन-आधार'],
            ['Affidavit', 'शपथ पत्र', 'एफिडेविट'],
            ['Ration card', 'राशन कार्ड', null],
            ['SSO ID', 'SSO आईडी', null],
            ['Tehsildar', 'तहसीलदार', null],
            ['Patwari', 'पटवारी', null],
        ] as [$en, $hi, $wrong]) {
            GlossaryTerm::firstOrCreate(['term_en' => $en], ['term_hi' => $hi, 'wrong_hi' => $wrong]);
        }

        $check = 'Fees can differ by service and kiosk. Check the current fee on the e-Mitra portal or ask at your e-Mitra kiosk.';
        $checkHi = 'फीस सेवा और कियोस्क के हिसाब से अलग हो सकती है। ताज़ा फीस ई-मित्र पोर्टल पर देखें या अपने ई-मित्र कियोस्क पर पूछें।';
        $time = 'Varies — check the application status on the portal.';
        $timeHi = 'अलग-अलग — पोर्टल पर आवेदन की स्थिति देखें।';
        $applySteps = "Log in to SSO Rajasthan with your SSO ID, or visit an e-Mitra kiosk.\nOpen the e-Mitra service and search for this service.\nFill in the form using your Jan Aadhaar details.\nUpload the documents and pay the fee.\nSave the application number and check the status on the portal.\nDownload the certificate when it is approved.";
        $applyStepsHi = "SSO राजस्थान पर अपनी SSO आईडी से लॉगिन करें, या ई-मित्र कियोस्क पर जाएँ।\nई-मित्र सेवा खोलें और यह सेवा खोजें।\nजन आधार की जानकारी से फ़ॉर्म भरें।\nदस्तावेज़ अपलोड करें और फीस जमा करें।\nआवेदन नंबर संभाल कर रखें और पोर्टल पर स्थिति देखें।\nमंज़ूरी के बाद प्रमाण पत्र डाउनलोड करें।";
        $common = ['hi_origin' => 'manual', 'status' => 'draft', 'en_reviewed' => false, 'hi_reviewed' => false,
            'official_url' => 'https://emitra.rajasthan.gov.in/', 'source_name' => 'e-Mitra portal, Govt of Rajasthan',
            'fees_en' => $check, 'fees_hi' => $checkHi, 'time_en' => $time, 'time_hi' => $timeHi,
            'steps_en' => $applySteps, 'steps_hi' => $applyStepsHi];

        $samples = [
            ['aay-praman-patra', $cert, 'Income certificate', 'आय प्रमाण पत्र', 'income certificate, aay praman patra, aay pramaan patra, आमदनी प्रमाण पत्र',
                'A certificate that states your family’s yearly income. It is often asked for scholarships, fee concessions and welfare schemes.',
                'यह प्रमाण पत्र आपके परिवार की सालाना आय बताता है। छात्रवृत्ति, फीस में छूट और कल्याण योजनाओं के लिए अक्सर इसकी ज़रूरत होती है।',
                "Jan Aadhaar card\nAadhaar card\nPassport size photo\nProof of income (salary slip or self-declaration, as asked on the portal)\nAffidavit, if asked",
                "जन आधार कार्ड\nआधार कार्ड\nपासपोर्ट साइज़ फोटो\nआय का प्रमाण (सैलरी स्लिप या स्व-घोषणा, जैसा पोर्टल पर माँगा जाए)\nशपथ पत्र, अगर माँगा जाए"],
            ['mool-niwas-praman-patra', $cert, 'Domicile certificate', 'मूल निवास प्रमाण पत्र', 'domicile certificate, mool niwas, mul nivas, residence certificate, bonafide',
                'A certificate that shows you are a resident of Rajasthan. It is used for state jobs, admissions and some schemes.',
                'यह प्रमाण पत्र बताता है कि आप राजस्थान के मूल निवासी हैं। राज्य की नौकरियों, दाख़िले और कुछ योजनाओं में इसका इस्तेमाल होता है।',
                "Jan Aadhaar card\nAadhaar card\nPassport size photo\nProof of residence (as listed on the portal)\nAffidavit, if asked",
                "जन आधार कार्ड\nआधार कार्ड\nपासपोर्ट साइज़ फोटो\nनिवास का प्रमाण (जैसा पोर्टल पर बताया गया हो)\nशपथ पत्र, अगर माँगा जाए"],
            ['jati-praman-patra', $cert, 'Caste certificate', 'जाति प्रमाण पत्र', 'caste certificate, jati praman patra, jaati, sc st obc certificate',
                'A certificate that states your caste category (SC, ST, OBC and others). It is needed for reservation in education, jobs and schemes.',
                'यह प्रमाण पत्र आपकी जाति की श्रेणी (SC, ST, OBC आदि) बताता है। शिक्षा, नौकरी और योजनाओं में आरक्षण के लिए इसकी ज़रूरत होती है।',
                "Jan Aadhaar card\nAadhaar card\nPassport size photo\nCaste proof of a family member, if available\nAffidavit, if asked",
                "जन आधार कार्ड\nआधार कार्ड\nपासपोर्ट साइज़ फोटो\nपरिवार के किसी सदस्य का जाति प्रमाण, अगर हो\nशपथ पत्र, अगर माँगा जाए"],
            ['jan-aadhaar', $id, 'Jan Aadhaar enrolment', 'जन आधार नामांकन', 'jan aadhaar, jan aadhar card, janaadhaar, family id, जनआधार',
                'Jan Aadhaar is the family ID of Rajasthan. Most state services and schemes use it, so enrol your family first.',
                'जन आधार राजस्थान का पारिवारिक पहचान पत्र है। राज्य की ज़्यादातर सेवाएँ और योजनाएँ इसी से जुड़ी हैं, इसलिए पहले परिवार का नामांकन कराएँ।',
                "Aadhaar card of each family member\nBank account details of the head of family\nPassport size photo, if asked",
                "परिवार के हर सदस्य का आधार कार्ड\nपरिवार के मुखिया के बैंक खाते की जानकारी\nपासपोर्ट साइज़ फोटो, अगर माँगी जाए"],
        ];
        foreach ($samples as $i => [$slug, $cat, $en, $hi, $aliases, $sumEn, $sumHi, $docsEn, $docsHi]) {
            if (Service::where('slug', $slug)->exists()) continue;
            Service::create($common + [
                'slug' => $slug, 'service_category_id' => $cat->id, 'name_en' => $en, 'name_hi' => $hi, 'aliases' => $aliases,
                'summary_en' => $sumEn, 'summary_hi' => $sumHi, 'documents_en' => $docsEn, 'documents_hi' => $docsHi, 'sort' => $i + 1,
                'notes_en' => '<p><b>Sample content — needs review.</b> Check every line against the official portal before publishing.</p>',
                'notes_hi' => '<p><b>नमूना जानकारी — जाँच बाकी है।</b> प्रकाशित करने से पहले हर पंक्ति आधिकारिक पोर्टल से मिलाएँ।</p>',
            ] + ($slug === 'jan-aadhaar' ? ['official_url' => 'https://janaadhaar.rajasthan.gov.in/', 'source_name' => 'Jan Aadhaar portal, Govt of Rajasthan',
                'steps_en' => "Visit an e-Mitra kiosk or the Jan Aadhaar portal.\nGive the Aadhaar of every family member and the bank details.\nCheck the details and submit.\nSave the enrolment number; download the Jan Aadhaar card when it is ready.",
                'steps_hi' => "ई-मित्र कियोस्क या जन आधार पोर्टल पर जाएँ।\nपरिवार के हर सदस्य का आधार और बैंक की जानकारी दें।\nजानकारी जाँच कर जमा करें।\nनामांकन नंबर संभाल कर रखें; तैयार होने पर जन आधार कार्ड डाउनलोड करें।"] : []));
        }

        $this->casteGuide();

        // header link to the services list (once)
        if (!MenuItem::where('location', 'header')->where('url', '/services')->exists() && MenuItem::where('location', 'header')->exists()) {
            MenuItem::where('location', 'header')->whereNull('parent_id')->where('sort', '>=', 3)->increment('sort');
            MenuItem::create(['location' => 'header', 'type' => 'link', 'label_en' => 'e-Mitra Services', 'label_hi' => 'ई-मित्र सेवाएँ', 'url' => '/services', 'sort' => 3]);
        }
    }

    /**
     * Full article-style SAMPLE for the caste certificate page (benefits, eligibility, how to apply in tabs, status, FAQ).
     * Written in our own words for this site; facts must be checked against the official source before publishing.
     * Runs once: skipped when the page already has tabbed sections.
     */
    private function casteGuide(): void
    {
        $s = Service::where('slug', 'jati-praman-patra')->first();
        if (!$s || $s->sections()->whereNotNull('group_en')->exists()) return;

        $s->update([
            'summary_en' => 'A caste certificate (Jati Praman Patra) is an official document that shows you belong to a Scheduled Caste (SC), Scheduled Tribe (ST), Other Backward Class (OBC) or More Backward Class (MBC) of Rajasthan. You need it to claim reservation and other benefits meant for these groups.',
            'summary_hi' => 'जाति प्रमाण पत्र एक आधिकारिक दस्तावेज़ है जो बताता है कि आप राजस्थान की अनुसूचित जाति (SC), अनुसूचित जनजाति (ST), अन्य पिछड़ा वर्ग (OBC) या अति पिछड़ा वर्ग (MBC) से हैं। इन वर्गों के लिए तय आरक्षण और दूसरे लाभ लेने के लिए इसकी ज़रूरत होती है।',
            'documents_en' => "Filled application form (separate forms for SC/ST and for OBC/MBC)\nCaste certificate of your father or a close blood relative, if available\nAffidavit on ₹10 stamp paper about your caste and residence\nProof of address — Jan Aadhaar, Aadhaar or ration card\nIncome certificate (for OBC / MBC)\nPatwari report or local verification, if asked\nPassport size photo\nVerification by two government employees, if asked",
            'documents_hi' => "भरा हुआ आवेदन फ़ॉर्म (SC/ST और OBC/MBC के लिए अलग-अलग फ़ॉर्म)\nपिता या किसी नज़दीकी रक्त संबंधी का जाति प्रमाण पत्र, अगर हो\n₹10 के स्टाम्प पेपर पर जाति और निवास का शपथ पत्र\nपते का प्रमाण — जन आधार, आधार या राशन कार्ड\nआय प्रमाण पत्र (OBC / MBC के लिए)\nपटवारी रिपोर्ट या स्थानीय सत्यापन, अगर माँगा जाए\nपासपोर्ट साइज़ फोटो\nदो सरकारी कर्मचारियों का सत्यापन, अगर माँगा जाए",
            'fees_en' => 'No fee at the Tehsil office; a ₹2 court fee ticket is usually attached to the form. e-Mitra centres add their service charge.',
            'fees_hi' => 'तहसील कार्यालय में कोई फीस नहीं; फ़ॉर्म पर आमतौर पर ₹2 का कोर्ट फीस टिकट लगता है। ई-मित्र केंद्र अपना सेवा शुल्क लेते हैं।',
            'aliases' => 'caste certificate, jati praman patra, jaati praman patra, sc st obc mbc certificate, कास्ट सर्टिफिकेट',
        ]);
        $s->sections()->delete();

        $rows = [
            ['list', 'Benefits of a caste certificate', 'जाति प्रमाण पत्र के फ़ायदे',
                "Reservation in government jobs\nReserved seats in schools, colleges and universities\nScholarships and fee concessions\nAge relaxation in recruitment exams\nBenefits under state and central welfare schemes\nSubsidies and loans meant for reserved categories\nReserved seats in panchayat and local body elections",
                "सरकारी नौकरियों में आरक्षण\nस्कूल, कॉलेज और विश्वविद्यालयों में आरक्षित सीटें\nछात्रवृत्ति और फीस में छूट\nभर्ती परीक्षाओं में आयु सीमा में छूट\nराज्य और केंद्र की कल्याण योजनाओं का लाभ\nआरक्षित वर्गों के लिए सब्सिडी और ऋण\nपंचायत और स्थानीय निकाय चुनावों में आरक्षित सीटें"],
            ['list', 'Who can apply', 'कौन आवेदन कर सकता है',
                "You are a permanent resident of Rajasthan\nYour caste is in Rajasthan's list of SC, ST, OBC or MBC castes\nFor OBC / MBC, the income rules for the non-creamy layer may apply",
                "आप राजस्थान के मूल निवासी हैं\nआपकी जाति राजस्थान की SC, ST, OBC या MBC सूची में है\nOBC / MBC के लिए नॉन-क्रीमी लेयर की आय सीमा लागू हो सकती है"],
            ['steps', 'Online (SSO)', 'ऑनलाइन (SSO)',
                "Log in at sso.rajasthan.gov.in with your SSO ID (create one if you do not have it).\nOpen the e-Mitra app from the dashboard and search for “Caste certificate”.\nChoose your category: SC/ST or OBC/MBC.\nEnter your Jan Aadhaar number; most personal and address details fill in from it — check them.\nUpload the documents listed above.\nPay the fee and submit. Save the application number.\nWhen the application is approved, download and print the certificate from the same service.",
                "sso.rajasthan.gov.in पर अपनी SSO आईडी से लॉगिन करें (न हो तो नई बनाएँ)।\nडैशबोर्ड से ई-मित्र ऐप खोलें और “जाति प्रमाण पत्र” खोजें।\nअपनी श्रेणी चुनें: SC/ST या OBC/MBC।\nजन आधार नंबर डालें; ज़्यादातर निजी और पते की जानकारी अपने-आप भर जाती है — उसे जाँच लें।\nऊपर दिए दस्तावेज़ अपलोड करें।\nफीस जमा करें और आवेदन भेजें। आवेदन नंबर संभाल कर रखें।\nमंज़ूरी के बाद उसी सेवा से प्रमाण पत्र डाउनलोड करके प्रिंट करें।", 'How to apply', 'आवेदन कैसे करें'],
            ['steps', 'At an e-Mitra centre', 'ई-मित्र केंद्र पर',
                "Go to your nearest e-Mitra kiosk with the original documents.\nThe operator fills the form and uploads your documents.\nPay the fee and service charge.\nTake the receipt with the application number; you also get SMS updates.\nCollect the printed certificate from the kiosk once it is approved.",
                "मूल दस्तावेज़ लेकर नज़दीकी ई-मित्र कियोस्क पर जाएँ।\nऑपरेटर फ़ॉर्म भरकर आपके दस्तावेज़ अपलोड करेगा।\nफीस और सेवा शुल्क जमा करें।\nआवेदन नंबर वाली रसीद लें; SMS से भी जानकारी मिलती रहेगी।\nमंज़ूरी के बाद कियोस्क से छपा हुआ प्रमाण पत्र ले लें।", 'How to apply', 'आवेदन कैसे करें'],
            ['steps', 'At the Tehsil office', 'तहसील कार्यालय में',
                "Get the application form for your category (SC/ST or OBC/MBC).\nFill it in and paste your photo and the ₹2 court fee ticket.\nAttach copies of the documents and the affidavit.\nGet the verification done as asked (for example by the Patwari).\nSubmit the form at the Tehsil office and keep the receipt.",
                "अपनी श्रेणी (SC/ST या OBC/MBC) का आवेदन फ़ॉर्म लें।\nफ़ॉर्म भरें, फोटो और ₹2 का कोर्ट फीस टिकट लगाएँ।\nदस्तावेज़ों की कॉपी और शपथ पत्र साथ लगाएँ।\nजैसा कहा जाए वैसा सत्यापन कराएँ (जैसे पटवारी से)।\nतहसील कार्यालय में फ़ॉर्म जमा करें और रसीद संभाल कर रखें।", 'How to apply', 'आवेदन कैसे करें'],
            ['links', 'Official links', 'आधिकारिक लिंक',
                "SSO Rajasthan login | https://sso.rajasthan.gov.in/\ne-Mitra portal | https://emitra.rajasthan.gov.in/",
                "SSO राजस्थान लॉगिन | https://sso.rajasthan.gov.in/\nई-मित्र पोर्टल | https://emitra.rajasthan.gov.in/"],
            ['text', 'Check your application status', 'आवेदन की स्थिति कैसे देखें',
                "Open the e-Mitra portal and choose the option to check the status of an application. Enter your application or token number to see where your application is.\n\nIf you applied through SSO, you can also see the status in the same service on your SSO dashboard. Updates are sent by SMS to the mobile number linked to your Jan Aadhaar.",
                "ई-मित्र पोर्टल खोलें और आवेदन की स्थिति देखने का विकल्प चुनें। आवेदन या टोकन नंबर डालकर देखें कि आपका आवेदन कहाँ तक पहुँचा है।\n\nअगर आपने SSO से आवेदन किया है, तो SSO डैशबोर्ड पर उसी सेवा में भी स्थिति दिख जाती है। जन आधार से जुड़े मोबाइल नंबर पर SMS से भी जानकारी आती है।"],
            ['note', 'Sample content', 'नमूना जानकारी',
                "<b>Sample content — needs review.</b> Check every point (documents, fee, forms) against the official source before publishing.",
                "<b>नमूना जानकारी — जाँच बाकी है।</b> प्रकाशित करने से पहले हर बात (दस्तावेज़, फीस, फ़ॉर्म) आधिकारिक स्रोत से मिलाएँ।"],
        ];
        foreach ($rows as $i => $r) {
            $s->sections()->create(['type' => $r[0], 'title_en' => $r[1], 'title_hi' => $r[2], 'body_en' => $r[3], 'body_hi' => $r[4],
                'group_en' => $r[5] ?? null, 'group_hi' => $r[6] ?? null, 'sort' => $i + 1]);
        }

        if (!$s->answers()->exists()) {
            foreach ([
                ['Who issues the caste certificate in Rajasthan?', 'राजस्थान में जाति प्रमाण पत्र कौन जारी करता है?',
                    'It is issued by the revenue department, usually through the Tehsil office. You can apply online through SSO / e-Mitra.', 'यह राजस्व विभाग जारी करता है, आमतौर पर तहसील कार्यालय के ज़रिए। आप SSO / ई-मित्र से ऑनलाइन आवेदन कर सकते हैं।'],
                ['Can I apply without my father\'s caste certificate?', 'क्या पिता के जाति प्रमाण पत्र के बिना आवेदन कर सकते हैं?',
                    'Yes. The certificate of a close blood relative helps, but if no one in the family has one, the affidavit and local verification are used.', 'हाँ। किसी नज़दीकी रक्त संबंधी का प्रमाण पत्र मदद करता है, लेकिन परिवार में किसी के पास न हो तो शपथ पत्र और स्थानीय सत्यापन से काम होता है।'],
                ['How do I know my application was approved?', 'कैसे पता चलेगा कि आवेदन मंज़ूर हो गया?',
                    'You get an SMS on the mobile number linked to your Jan Aadhaar. You can also check the status on the e-Mitra portal or your SSO dashboard.', 'जन आधार से जुड़े मोबाइल पर SMS आता है। ई-मित्र पोर्टल या SSO डैशबोर्ड पर भी स्थिति देख सकते हैं।'],
            ] as $i => [$qe, $qh, $ae, $ah]) {
                $s->answers()->create(['question_en' => $qe, 'question_hi' => $qh, 'answer_en' => $ae, 'answer_hi' => $ah, 'is_published' => true, 'published_at' => now(), 'sort' => $i + 1]);
            }
        }
    }
}
