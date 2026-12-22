-- Helper live DB changes, 2026-12-20: Shok Sandesh (/shok-sandesh)
-- Safe to run more than once: skipped if the tool already exists.
-- Run in phpMyAdmin on the live Helper database (SQL tab).

SET NAMES utf8mb4;

INSERT INTO `tools` (`category_id`, `slug`, `view`, `name_en`, `name_hi`, `menu_sub_en`, `menu_sub_hi`, `desc_en`, `desc_hi`, `tile_title_en`, `tile_title_hi`, `tile_desc_en`, `tile_desc_hi`, `badge_en`, `badge_hi`, `icon`, `color`, `search_keywords`, `meta_title_en`, `meta_title_hi`, `meta_desc_en`, `meta_desc_hi`, `meta_keywords`, `og_image`, `schema_json`, `about_en`, `about_hi`, `is_featured`, `featured_sort`, `sort`, `is_active`, `views`, `created_at`, `updated_at`, `tips_en`, `tips_hi`)
SELECT (SELECT id FROM categories WHERE slug = 'print' LIMIT 1),
       'shok-sandesh',
       'shok-sandesh',
       'Shok Sandesh',
       'शोक संदेश',
       '4 condolence cards on one A4 page',
       'एक A4 पेज पर 4 शोक संदेश कार्ड',
       'Fill in the details and print 4 शोक संदेश cards on one A4 landscape page as an HD JPG',
       'जानकारी भरें और एक A4 आड़े पेज पर 4 शोक संदेश कार्ड HD JPG में प्रिंट करें',
       NULL,
       NULL,
       NULL,
       NULL,
       'New',
       'नया',
       'flower',
       '#636366',
       'shok sandesh shok patrika condolence card death card uthavna tiye ki baithak pagdi dastur shradhanjali print शोक संदेश शोक पत्रिका तीये की बैठक पगड़ी दस्तूर उठावना श्रद्धांजलि कार्ड',
       'Shok Sandesh Card Maker – 4 Condolence Cards on A4, HD JPG | Helper',
       'शोक संदेश कार्ड मेकर – A4 पर 4 कार्ड, HD JPG | Helper',
       'Free शोक संदेश (condolence card) maker in Hindi. Add the photo, name, date of passing, तीये की बैठक and other rituals, place and family names, and download 4 cards on one A4 landscape page as a 300 dpi JPG.',
       'फ्री शोक संदेश कार्ड मेकर। फोटो, नाम, स्वर्गवास की तारीख, तीये की बैठक व अन्य कार्यक्रम, स्थान और परिवार के नाम डालें, और एक A4 आड़े पेज पर 4 कार्ड 300 dpi JPG में डाउनलोड करें।',
       'shok sandesh, shok sandesh card, condolence card hindi, tiye ki baithak card, शोक संदेश',
       NULL,
       '[{\"@context\":\"https://schema.org\",\"@type\":\"WebApplication\",\"name\":\"Shok Sandesh\",\"url\":\"shok-sandesh.html\",\"applicationCategory\":\"UtilitiesApplication\",\"operatingSystem\":\"Any\",\"inLanguage\":[\"en\",\"hi\"],\"description\":\"Free शोक संदेश (condolence card) maker in Hindi. Add the photo, name, date of passing, तीये की बैठक and other rituals, place and family names, and download 4 cards on one A4 landscape page as a 300 dpi JPG.\",\"offers\":{\"@type\":\"Offer\",\"price\":\"0\",\"priceCurrency\":\"INR\"},\"isPartOf\":{\"@type\":\"WebSite\",\"name\":\"Helper\"}},{\"@context\":\"https://schema.org\",\"@type\":\"BreadcrumbList\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Helper\",\"item\":\"index.html\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Shok Sandesh\",\"item\":\"shok-sandesh.html\"}]},{\"@context\":\"https://schema.org\",\"@type\":\"FAQPage\",\"mainEntity\":[{\"@type\":\"Question\",\"name\":\"Can I change the wording?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"Yes. Tick “Write the whole message myself”, and every heading and label can be changed.\"}},{\"@type\":\"Question\",\"name\":\"Are the details uploaded?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"No. The card is made in your browser; the details are kept only in this browser.\"}}]}]',
       '<h2>A शोक संदेश card in a few minutes</h2><p>Add the photo and name of the late person, the date of passing and the rituals such as तीये की बैठक, नवीं का न्हाण or पगड़ी दस्तूर with their dates. The day of the week is written by itself. Helper writes the message in the usual format and puts 4 cards on one A4 landscape page.</p><h3>Printing</h3><ul><li>The JPG is 3508 × 2480 pixels, A4 at 300 dpi, so text stays sharp.</li><li>Print on A4, landscape, at 100% or “Fit to page”, and cut along the dashed lines.</li><li>Leave the “To whom” list empty to write the village and name by hand, or type one name per line and every 4 names make one page.</li></ul><h3>Frequently asked questions</h3><h4>Can I change the wording?</h4><p>Yes. Tick “Write the whole message myself”, and every heading and label can be changed.</p><h4>Are the details uploaded?</h4><p>No. The card is made in your browser; the details are kept only in this browser.</p>',
       '<h2>कुछ ही मिनट में शोक संदेश कार्ड</h2><p>स्वर्गीय की फोटो और नाम, स्वर्गवास की तारीख और तीये की बैठक, नवीं का न्हाण या पगड़ी दस्तूर जैसे कार्यक्रम उनकी तारीख के साथ डालें। वार अपने आप लिखा जाता है। Helper संदेश को सामान्य फ़ॉर्मेट में लिखकर एक A4 आड़े पेज पर 4 कार्ड लगा देता है।</p><h3>प्रिंट करना</h3><ul><li>JPG 3508 × 2480 पिक्सल (A4, 300 dpi) की है, इसलिए अक्षर साफ़ छपते हैं।</li><li>A4 पर आड़ा (Landscape), 100% या “Fit to page” पर प्रिंट करें और डैश वाली लाइनों पर काटें।</li><li>गांव और नाम हाथ से लिखने हों तो “किसको” सूची खाली छोड़ें, या हर लाइन में एक नाम लिखें — हर 4 नाम का एक पेज बनेगा।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मैं शब्द बदल सकता हूँ?</h4><p>हाँ। “पूरा संदेश मैं खुद लिखूँगा” पर टिक करें, और हर हेडिंग व लेबल बदला जा सकता है।</p><h4>क्या जानकारी अपलोड होती है?</h4><p>नहीं। कार्ड आपके ब्राउज़र में बनता है; जानकारी सिर्फ़ इसी ब्राउज़र में रहती है।</p>',
       0,
       0,
       (SELECT IFNULL(MAX(t.sort),0)+1 FROM tools t),
       1,
       2,
       NOW(),
       NOW(),
       '🖨️ Print on A4, landscape, at 100% or Fit to page\n✂️ Cut along the dashed lines to get 4 cards\n📅 Pick dates; the day (वार) is written by itself\n✍️ Leave the To whom list empty to write names by hand',
       '🖨️ A4 पर आड़ा (Landscape), 100% या Fit to page पर प्रिंट करें\n✂️ डैश वाली लाइनों पर काटकर 4 कार्ड बनाएँ\n📅 तारीख चुनें; वार अपने आप लिखा जाता है\n✍️ नाम हाथ से लिखने हों तो “किसको” सूची खाली छोड़ें'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tools` WHERE `slug` = 'shok-sandesh');
