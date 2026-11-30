<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

/** Background Remover, Stamp Typing, Certificate Maker, Document Scanner, Letterhead Maker, Card Print and Duplicate ID (for Lamination). Safe to re-run: existing rows are left as the admin edited them. */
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
            [
                'slug' => 'document-scanner', 'view' => 'document-scanner', 'cat' => 'print', 'icon' => 'scan-line', 'color' => '#0a84ff',
                'name_en' => 'Document Scanner', 'name_hi' => 'डॉक्यूमेंट स्कैनर',
                'menu_sub_en' => 'Photo to clean scan, PDF', 'menu_sub_hi' => 'फोटो से साफ़ स्कैन, PDF',
                'desc_en' => 'Turn phone photos of pages into clean scans, then print or save PDF', 'desc_hi' => 'पेज की मोबाइल फोटो को साफ़ स्कैन बनाएँ, फिर प्रिंट करें या PDF सेव करें',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'document scanner scan photo to scan cam scanner camscanner pdf black and white crop page print स्कैनर स्कैन कॉपी दस्तावेज़',
                'meta_title_en' => 'Document Scanner Online – Photo to Clean Scan & PDF, Free | Helper',
                'meta_title_hi' => 'डॉक्यूमेंट स्कैनर ऑनलाइन – फोटो से साफ़ स्कैन और PDF, फ्री | Helper',
                'meta_desc_en' => 'Free online document scanner. Crop a phone photo of a page by its corners, straighten it, make it look like a clean scan in colour or black and white, then print or save as PDF. No upload.',
                'meta_desc_hi' => 'फ्री ऑनलाइन डॉक्यूमेंट स्कैनर। पेज की मोबाइल फोटो के कोने ठीक करें, उसे सीधा करें, रंगीन या ब्लैक एंड व्हाइट साफ़ स्कैन बनाएँ, फिर प्रिंट करें या PDF सेव करें। कोई अपलोड नहीं।',
                'meta_keywords' => 'document scanner online, photo to scan, scan to pdf, black and white scan, cam scanner alternative',
                'about_en' => '<h2>Make a clean scan from a phone photo</h2><p>Add photos of your pages. Helper finds the page in each photo and lets you move its four corners. It then straightens the page, removes shadows and makes the paper white, so it looks like it came from a scanner.</p><h3>Scan looks</h3><ul><li><strong>Magic colour</strong> keeps stamps and coloured ink, with white paper.</li><li><strong>Black &amp; white</strong> looks like a photocopy and makes small files.</li><li><strong>Grayscale</strong> and <strong>Original</strong> are there when you need them.</li></ul><h3>Frequently asked questions</h3><h4>Are my photos uploaded?</h4><p>No. Everything happens in your browser, so your documents stay on your device.</p><h4>Can I use it for any document?</h4><p>Use it only for your own documents, or documents you are allowed to copy. A scan is a copy, not an original. Do not change or misuse any document, ID or certificate.</p>',
                'about_hi' => '<h2>मोबाइल फोटो से साफ़ स्कैन बनाएँ</h2><p>अपने पेज की फोटो डालें। Helper हर फोटो में पेज ढूँढता है और उसके चारों कोने ठीक करने देता है। फिर पेज को सीधा करता है, परछाईं हटाता है और कागज़ को सफ़ेद करता है, ताकि वह स्कैनर से निकला जैसा दिखे।</p><h3>स्कैन लुक</h3><ul><li><strong>मैजिक कलर</strong> सफ़ेद कागज़ के साथ मुहर और रंगीन स्याही बनाए रखता है।</li><li><strong>ब्लैक एंड व्हाइट</strong> फोटोकॉपी जैसा दिखता है और फ़ाइल छोटी बनती है।</li><li>ज़रूरत हो तो <strong>ग्रेस्केल</strong> और <strong>ओरिजिनल</strong> भी हैं।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मेरी फोटो अपलोड होती हैं?</h4><p>नहीं। सब कुछ आपके ब्राउज़र में होता है, इसलिए आपके दस्तावेज़ आपके डिवाइस पर ही रहते हैं।</p><h4>क्या इसे किसी भी दस्तावेज़ के लिए इस्तेमाल कर सकते हैं?</h4><p>इसे केवल अपने दस्तावेज़ों, या उन दस्तावेज़ों के लिए इस्तेमाल करें जिनकी कॉपी बनाने की अनुमति आपके पास है। स्कैन एक कॉपी है, ओरिजिनल नहीं। किसी भी दस्तावेज़, पहचान पत्र या प्रमाण पत्र को न बदलें और गलत उपयोग न करें।</p>',
                'faq' => [['Are my photos uploaded?', 'No. Everything happens in your browser, so your documents stay on your device.']],
            ],
            [
                'slug' => 'letterhead-maker', 'view' => 'letterhead-maker', 'cat' => 'print', 'icon' => 'letter-text', 'color' => '#5856d6',
                'name_en' => 'Letterhead Maker', 'name_hi' => 'लेटरहेड मेकर',
                'menu_sub_en' => 'Your details on an A4 letterhead', 'menu_sub_hi' => 'आपकी जानकारी A4 लेटरहेड पर',
                'desc_en' => 'Type your name, address and contacts once and print a ready letterhead', 'desc_hi' => 'नाम, पता और संपर्क एक बार लिखें और तैयार लेटरहेड प्रिंट करें',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'letterhead maker letter head pad design print pdf shop office business logo address लेटरहेड लेटर हेड पैड',
                'meta_title_en' => 'Letterhead Maker Online – Free A4 Letterhead with Logo, Print & PDF | Helper',
                'meta_title_hi' => 'लेटरहेड मेकर ऑनलाइन – लोगो के साथ फ्री A4 लेटरहेड, प्रिंट व PDF | Helper',
                'meta_desc_en' => 'Free letterhead maker. Enter your name, address, phone, email and logo, choose a design and colour, and print an A4 letterhead or save it as PDF. Hindi and English.',
                'meta_desc_hi' => 'फ्री लेटरहेड मेकर। अपना नाम, पता, फ़ोन, ईमेल और लोगो डालें, डिज़ाइन व रंग चुनें, और A4 लेटरहेड प्रिंट करें या PDF सेव करें। हिंदी और English में।',
                'meta_keywords' => 'letterhead maker, letter head design, letterhead pdf, letterhead with logo, hindi letterhead',
                'about_en' => '<h2>A ready letterhead in a minute</h2><p>Type your name, address and contact details once. Pick one of four designs and a colour, add your logo if you have one, and Helper places everything neatly on an A4 page. Print it blank to write by hand, or type your letter and print it together.</p><h3>What you can add</h3><ul><li>Name, tagline, address, phone, email, website and a registration number or GSTIN</li><li>Your own logo</li><li>A Ref. No. and Date line in English or Hindi, the letter text and a sign-off</li></ul><h3>Frequently asked questions</h3><h4>Who can use it?</h4><p>Anyone, for their own letterhead or their own shop, office or organisation. Do not use the name, logo, emblem or seal of any government office, company or person without permission.</p><h4>Are my details saved?</h4><p>Only in your own browser, so they are there next time. Nothing is sent to Helper.</p>',
                'about_hi' => '<h2>एक मिनट में तैयार लेटरहेड</h2><p>अपना नाम, पता और संपर्क एक बार लिखें। चार में से एक डिज़ाइन और रंग चुनें, लोगो हो तो लगाएँ, और Helper सब कुछ A4 पेज पर सही जगह सजा देता है। हाथ से लिखने के लिए खाली प्रिंट करें, या अपना पत्र लिखकर साथ में प्रिंट करें।</p><h3>आप क्या जोड़ सकते हैं</h3><ul><li>नाम, टैगलाइन, पता, फ़ोन, ईमेल, वेबसाइट और रजिस्ट्रेशन नंबर या GSTIN</li><li>अपना लोगो</li><li>हिंदी या English में पत्रांक व दिनांक लाइन, पत्र का मैटर और हस्ताक्षर के पास का टेक्स्ट</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>इसे कौन इस्तेमाल कर सकता है?</h4><p>कोई भी, अपने लिए या अपनी दुकान, ऑफ़िस या संस्था के लेटरहेड के लिए। किसी सरकारी कार्यालय, कंपनी या व्यक्ति का नाम, लोगो, चिह्न या मुहर बिना अनुमति के न लगाएँ।</p><h4>क्या मेरी जानकारी सेव होती है?</h4><p>सिर्फ़ आपके अपने ब्राउज़र में, ताकि अगली बार मिल जाए। Helper को कुछ नहीं भेजा जाता।</p>',
                'faq' => [['Who can use it?', 'Anyone, for their own letterhead or their own shop, office or organisation. Do not use the name, logo, emblem or seal of any government office, company or person without permission.']],
            ],
            [
                'slug' => 'pdf-card-print', 'view' => 'pdf-card-print', 'cat' => 'print', 'icon' => 'id-card', 'color' => '#34c759',
                'name_en' => 'Card & Photo Print', 'name_hi' => 'कार्ड व फोटो प्रिंट',
                'menu_sub_en' => 'Aadhaar, Voter ID, marriage photo – 1 to 4', 'menu_sub_hi' => 'आधार, वोटर आईडी, मैरिज फोटो – 1 से 4',
                'desc_en' => 'Cut a card from a PDF or a photo to an exact size and print 1 to 4 on one sheet', 'desc_hi' => 'PDF से कार्ड या फोटो को सही साइज़ में काटें और एक शीट पर 1 से 4 प्रिंट करें',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'aadhaar card print e-aadhaar jan aadhaar voter id pan card crop pvc lamination pouch marriage photo joint photo couple photo 2x3 inch 5x7 cm 4x6 passport photo आधार कार्ड प्रिंट वोटर आईडी मैरिज फोटो जॉइंट फोटो',
                'meta_title_en' => 'Aadhaar Card Print from PDF – Crop Card, 4 on One A4 Sheet | Helper',
                'meta_title_hi' => 'PDF से आधार कार्ड प्रिंट – कार्ड काटें, एक A4 शीट पर 4 | Helper',
                'meta_desc_en' => 'Free tool to print only the card part of an e-Aadhaar, Jan Aadhaar or Voter ID PDF. Open the PDF with its password, select the card, and print 1, 2, 3 or 4 cards on one A4 sheet at real card size.',
                'meta_desc_hi' => 'ई-आधार, जन आधार या वोटर आईडी PDF से सिर्फ़ कार्ड वाला हिस्सा प्रिंट करने का फ्री टूल। पासवर्ड से PDF खोलें, कार्ड चुनें, और एक A4 शीट पर 1, 2, 3 या 4 कार्ड असली साइज़ में प्रिंट करें।',
                'meta_keywords' => 'aadhaar card print, e aadhaar card size print, jan aadhaar print, voter id print, card print a4, aadhaar crop',
                'about_en' => '<h2>Print only the card, not the whole page</h2><p>Downloaded cards like e-Aadhaar come as a full A4 page, but you only need the small card part. Open the PDF here, draw a box around the card, and add it to the sheet. Add the back side, or cards from other PDFs, and print up to four on one A4 sheet.</p><h3>How it works</h3><ul><li>Open the PDF. If it asks for a password, type it in. For e-Aadhaar it is the first 4 letters of the name in capitals plus the year of birth.</li><li>Drag on the page to select the card. “Card shape” keeps the box at ID card proportions.</li><li>Choose 1, 2, 3 or 4 per sheet, the print size, and print at 100% scale.</li></ul><h3>Frequently asked questions</h3><h4>Is my Aadhaar uploaded anywhere?</h4><p>No. The PDF is opened in your browser and never leaves your device. Only the free PDF reader is downloaded once.</p><h4>Can I print someone else’s card?</h4><p>Only when the owner asked you to, for example at your e-Mitra or CSC counter. Do not change any detail and do not make fake cards.</p>',
                'about_hi' => '<h2>पूरा पेज नहीं, सिर्फ़ कार्ड प्रिंट करें</h2><p>ई-आधार जैसे कार्ड पूरे A4 पेज में डाउनलोड होते हैं, जबकि ज़रूरत सिर्फ़ छोटे कार्ड वाले हिस्से की होती है। PDF यहाँ खोलें, कार्ड के चारों ओर बॉक्स बनाएँ और उसे शीट में जोड़ें। पीछे वाला हिस्सा या दूसरी PDF के कार्ड भी जोड़ें, और एक A4 शीट पर चार तक प्रिंट करें।</p><h3>कैसे चलता है</h3><ul><li>PDF खोलें। पासवर्ड माँगे तो डालें। ई-आधार में यह नाम के पहले 4 अक्षर CAPITAL में और जन्म का साल होता है।</li><li>पेज पर खींचकर कार्ड चुनें। “कार्ड का आकार” बॉक्स को आईडी कार्ड के अनुपात में रखता है।</li><li>शीट पर 1, 2, 3 या 4, प्रिंट साइज़ चुनें और 100% स्केल पर प्रिंट करें।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मेरा आधार कहीं अपलोड होता है?</h4><p>नहीं। PDF आपके ब्राउज़र में खुलती है और आपके डिवाइस से बाहर नहीं जाती। सिर्फ़ फ्री PDF रीडर एक बार डाउनलोड होता है।</p><h4>क्या मैं किसी और का कार्ड प्रिंट कर सकता हूँ?</h4><p>सिर्फ़ तब, जब कार्ड के मालिक ने कहा हो, जैसे आपके ई-मित्र या CSC काउंटर पर। कोई जानकारी न बदलें और नकली कार्ड न बनाएँ।</p>',
                'faq' => [['Is my Aadhaar uploaded anywhere?', 'No. The PDF is opened in your browser and never leaves your device. Only the free PDF reader is downloaded once.']],
            ],
            [
                'slug' => 'id-card-print', 'view' => 'id-card-print', 'cat' => 'print', 'icon' => 'flip-horizontal-2', 'color' => '#ff9500',
                'name_en' => 'Duplicate ID (for Lamination)', 'name_hi' => 'डुप्लीकेट आईडी (लेमिनेशन के लिए)',
                'menu_sub_en' => 'Scan to fold & laminate print', 'menu_sub_hi' => 'स्कैन से मोड़ने व लेमिनेशन वाला प्रिंट',
                'desc_en' => 'Crop the front and back scan of a card, fix colour, and print it to fold and laminate like the Aadhaar print', 'desc_hi' => 'कार्ड के आगे-पीछे का स्कैन क्रॉप करें, रंग ठीक करें, और आधार प्रिंट की तरह मोड़कर लेमिनेशन के लिए प्रिंट करें',
                'badge_en' => 'New', 'badge_hi' => 'नया',
                'search_keywords' => 'id card print front back both side aadhaar pan voter id driving licence ration card scan crop fold lamination pouch pvc card colour contrast आईडी कार्ड प्रिंट आगे पीछे दोनों तरफ़ मोड़ें लेमिनेशन स्कैन',
                'meta_title_en' => 'Duplicate ID (for Lamination) – Front & Back Card Print | Helper',
                'meta_title_hi' => 'डुप्लीकेट आईडी (लेमिनेशन के लिए) – कार्ड आगे-पीछे प्रिंट | Helper',
                'meta_desc_en' => 'Free tool to print both sides of an ID card on A4. Crop the front and back scan by its corners, fix brightness, contrast and colour, and print them side by side to cut, fold and laminate. No upload.',
                'meta_desc_hi' => 'आईडी कार्ड के दोनों तरफ़ A4 पर प्रिंट करने का फ्री टूल। आगे और पीछे का स्कैन कोनों से क्रॉप करें, चमक, कंट्रास्ट और रंग ठीक करें, और साथ-साथ प्रिंट करके काटें, मोड़ें और लेमिनेशन करें। कोई अपलोड नहीं।',
                'meta_keywords' => 'id card front back print, aadhaar both side print, card print for lamination, fold card print a4, scan crop card',
                'about_en' => '<h2>Front and back on one strip, ready to fold</h2><p>Add a scan or photo of the front and of the back of a card. Move the four corners onto the card and Helper straightens it to the real card shape. Fix brightness, contrast and colour, then print. Both sides sit next to each other with the fold line exactly in the middle of the A4 sheet, the same way the Aadhaar print does it.</p><h3>How to finish the card</h3><ul><li>Print on A4 at 100% scale.</li><li>Cut along the outer line, keeping both sides together as one strip.</li><li>Fold on the middle line with the printed sides outside. The front and back meet exactly back to back.</li><li>Put it in the middle of a 65 × 95 mm ID pouch, laminate and trim.</li></ul><h3>Frequently asked questions</h3><h4>Are my scans uploaded?</h4><p>No. Everything happens in your browser, so your card never leaves your device.</p><h4>Can I print someone else’s card?</h4><p>Only when the owner asked you to, for example at your e-Mitra or CSC counter. Do not change any detail and do not make fake cards.</p>',
                'about_hi' => '<h2>आगे और पीछे एक पट्टी में, मोड़ने के लिए तैयार</h2><p>कार्ड के आगे और पीछे का स्कैन या फोटो डालें। चारों कोनों को कार्ड पर रखें, Helper उसे सीधा करके असली कार्ड के आकार में ले आता है। चमक, कंट्रास्ट और रंग ठीक करें, फिर प्रिंट करें। दोनों तरफ़ साथ-साथ छपती हैं और मोड़ने की लाइन A4 शीट के ठीक बीच में रहती है, बिल्कुल आधार प्रिंट की तरह।</p><h3>कार्ड कैसे तैयार करें</h3><ul><li>A4 पर 100% स्केल पर प्रिंट करें।</li><li>बाहर की लाइन पर काटें, दोनों हिस्से एक पट्टी में साथ रहें।</li><li>बीच की लाइन पर मोड़ें, छपी हुई तरफ़ बाहर रहे। आगे और पीछे ठीक पीठ से पीठ मिलेंगे।</li><li>65 × 95 mm के आईडी पाउच के बीच में रखें, लेमिनेशन करें और काटें।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मेरा स्कैन अपलोड होता है?</h4><p>नहीं। सब कुछ आपके ब्राउज़र में होता है, आपका कार्ड आपके डिवाइस से बाहर नहीं जाता।</p><h4>क्या मैं किसी और का कार्ड प्रिंट कर सकता हूँ?</h4><p>सिर्फ़ तब, जब कार्ड के मालिक ने कहा हो, जैसे आपके ई-मित्र या CSC काउंटर पर। कोई जानकारी न बदलें और नकली कार्ड न बनाएँ।</p>',
                'faq' => [['Are my scans uploaded?', 'No. Everything happens in your browser, so your card never leaves your device.'], ['How do I fold the print?', 'Cut along the outer line, then fold on the middle line with the printed sides outside. The front and back meet exactly back to back, ready for a 65 × 95 mm lamination pouch.']],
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
                'sort' => ++$max, 'is_active' => true,
            ]);
        }
    }
}
