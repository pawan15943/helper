-- Helper live DB changes, 2026-11-30: Passport Photo Sheet (/passport-photo-sheet)
-- Safe to run more than once: skipped if the tool already exists.
-- Run in phpMyAdmin on the live Helper database (SQL tab).

SET NAMES utf8mb4;

INSERT INTO `tools` (`category_id`, `slug`, `view`, `name_en`, `name_hi`, `menu_sub_en`, `menu_sub_hi`, `desc_en`, `desc_hi`, `tile_title_en`, `tile_title_hi`, `tile_desc_en`, `tile_desc_hi`, `badge_en`, `badge_hi`, `icon`, `color`, `search_keywords`, `meta_title_en`, `meta_title_hi`, `meta_desc_en`, `meta_desc_hi`, `meta_keywords`, `og_image`, `schema_json`, `about_en`, `about_hi`, `is_featured`, `featured_sort`, `sort`, `is_active`, `created_at`, `updated_at`, `tips_en`, `tips_hi`)
SELECT (SELECT id FROM categories WHERE slug = 'photo' LIMIT 1),
       'passport-photo-sheet',
       'passport-photo-sheet',
       'Passport Photo Sheet',
       'पासपोर्ट फोटो शीट',
       '1–8 people, any number of copies',
       '1–8 लोग, कितनी भी कॉपी',
       'Print 1, 2, 4, 8, 16, 32 or any number of passport photos on 4×6 paper or A4',
       '4×6 पेपर या A4 पर 1, 2, 4, 8, 16, 32 या कितनी भी पासपोर्ट फोटो प्रिंट करें',
       NULL,
       NULL,
       NULL,
       NULL,
       'New',
       'नया',
       'layout-grid',
       '#0a84ff',
       'passport photo sheet passport size photo print 4x6 passport photo a4 passport photo 8 16 32 copies family passport photo multiple people 35x45 photo name dob पासपोर्ट फोटो शीट पासपोर्ट साइज फोटो प्रिंट 4x6 a4',
       'Passport Photo Sheet – 1 to 32+ Copies on 4×6 or A4, Name & DOB | Helper',
       'पासपोर्ट फोटो शीट – 4×6 या A4 पर 1 से 32+ कॉपी, नाम और जन्मतिथि | Helper',
       'Free passport photo sheet maker. Add 1 to 8 people, choose 1, 2, 4, 8, 16, 32 or any number of copies each, and print at real 35 × 45 mm size on 4×6 photo paper, A4 portrait or A4 landscape. Crop, colour, border, name and date of birth. PDF, JPG, PNG.',
       'फ्री पासपोर्ट फोटो शीट मेकर। 1 से 8 लोगों की फोटो डालें, हर एक की 1, 2, 4, 8, 16, 32 या कितनी भी कॉपी चुनें, और 4×6 फोटो पेपर, A4 खड़ा या आड़ा पर असली 35 × 45 mm साइज़ में प्रिंट करें। क्रॉप, रंग, बॉर्डर, नाम और जन्मतिथि। PDF, JPG, PNG।',
       'passport photo sheet, passport size photo print, 4x6 passport photo, a4 passport photo sheet, multiple passport photos',
       NULL,
       '[{\"@context\":\"https://schema.org\",\"@type\":\"WebApplication\",\"name\":\"Passport Photo Sheet\",\"url\":\"passport-photo-sheet.html\",\"applicationCategory\":\"UtilitiesApplication\",\"operatingSystem\":\"Any\",\"inLanguage\":[\"en\",\"hi\"],\"description\":\"Free passport photo sheet maker. Add 1 to 8 people, choose 1, 2, 4, 8, 16, 32 or any number of copies each, and print at real 35 × 45 mm size on 4×6 photo paper, A4 portrait or A4 landscape. Crop, colour, border, name and date of birth. PDF, JPG, PNG.\",\"offers\":{\"@type\":\"Offer\",\"price\":\"0\",\"priceCurrency\":\"INR\"},\"isPartOf\":{\"@type\":\"WebSite\",\"name\":\"Helper\"}},{\"@context\":\"https://schema.org\",\"@type\":\"BreadcrumbList\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Helper\",\"item\":\"index.html\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Passport Photo Sheet\",\"item\":\"passport-photo-sheet.html\"}]},{\"@context\":\"https://schema.org\",\"@type\":\"FAQPage\",\"mainEntity\":[{\"@type\":\"Question\",\"name\":\"How many passport photos fit on 4×6 and A4?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"8 photos of 35 × 45 mm fit on 4×6 photo paper, 30 on A4 portrait and 32 on A4 landscape.\"}},{\"@type\":\"Question\",\"name\":\"Can I print different people on one sheet?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"Yes. Add up to 8 people and choose the number of copies for each one.\"}}]}]',
       '<h2>Exactly as many passport photos as the customer asks for</h2><p>Someone needs 4 photos of a child, someone else 16 for a family form? Add each person’s photo, tap the number of copies — 1, 2, 4, 8, 16, 32, or type any number — and Helper lays them out at the real passport size. When one sheet is full, the rest go on the next sheet.</p><h3>Paper</h3><ul><li><strong>4×6 photo paper</strong> holds 8 photos of 35 × 45 mm.</li><li><strong>A4 portrait</strong> holds 30, <strong>A4 landscape</strong> holds 32.</li><li>Other sizes: 2 × 2 inch visa, 35 × 35, 30 × 40, stamp 25 × 35 and 20 × 25 mm.</li></ul><h3>Frequently asked questions</h3><h4>Will the photos come out at the right size?</h4><p>Yes, if you print at 100% (Actual size) with “Fit to page” turned off, on the same paper you chose.</p><h4>Can I put different people on one sheet?</h4><p>Yes, up to 8 people, each with their own number of copies, name and date of birth.</p>',
       '<h2>ग्राहक जितनी फोटो माँगे, बिल्कुल उतनी पासपोर्ट फोटो</h2><p>किसी को बच्चे की 4 फोटो चाहिए, किसी को परिवार के फ़ॉर्म के लिए 16? हर व्यक्ति की फोटो डालें, कॉपी की संख्या टैप करें — 1, 2, 4, 8, 16, 32, या कोई भी संख्या लिखें — और Helper उन्हें असली पासपोर्ट साइज़ में लगा देता है। एक शीट भरने पर बाकी अगली शीट पर आ जाती हैं।</p><h3>पेपर</h3><ul><li><strong>4×6 फोटो पेपर</strong> पर 35 × 45 mm की 8 फोटो आती हैं।</li><li><strong>A4 खड़ा</strong> पर 30, <strong>A4 आड़ा</strong> पर 32।</li><li>दूसरे साइज़: 2 × 2 इंच वीज़ा, 35 × 35, 30 × 40, स्टाम्प 25 × 35 और 20 × 25 mm।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या फोटो सही साइज़ में छपेंगी?</h4><p>हाँ, अगर आप उसी पेपर पर 100% (Actual size) पर, “Fit to page” बंद करके प्रिंट करें।</p><h4>क्या एक शीट पर अलग-अलग लोग आ सकते हैं?</h4><p>हाँ, 8 लोगों तक, हर एक की अपनी कॉपी की संख्या, नाम और जन्मतिथि के साथ।</p>',
       0,
       0,
       (SELECT IFNULL(MAX(t.sort),0)+1 FROM tools t),
       1,
       NOW(),
       NOW(),
       NULL,
       NULL
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tools` WHERE `slug` = 'passport-photo-sheet');
