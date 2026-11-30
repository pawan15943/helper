-- Helper live DB changes, 2026-11-30
-- Adds 2 tools: /id-card-print (Duplicate ID for Lamination) and /pdf-to-jpg (PDF to JPG).
-- Safe to run more than once: a tool that already exists is skipped.
-- Run in phpMyAdmin on the live Helper database (SQL tab).

SET NAMES utf8mb4;
-- Duplicate ID (for Lamination) (/id-card-print)
INSERT INTO `tools` (`category_id`, `slug`, `view`, `name_en`, `name_hi`, `menu_sub_en`, `menu_sub_hi`, `desc_en`, `desc_hi`, `tile_title_en`, `tile_title_hi`, `tile_desc_en`, `tile_desc_hi`, `badge_en`, `badge_hi`, `icon`, `color`, `search_keywords`, `meta_title_en`, `meta_title_hi`, `meta_desc_en`, `meta_desc_hi`, `meta_keywords`, `og_image`, `schema_json`, `about_en`, `about_hi`, `is_featured`, `featured_sort`, `sort`, `is_active`, `created_at`, `updated_at`, `tips_en`, `tips_hi`)
SELECT (SELECT id FROM categories WHERE slug = 'print' LIMIT 1),
       'id-card-print',
       'id-card-print',
       'Duplicate ID (for Lamination)',
       'डुप्लीकेट आईडी (लेमिनेशन के लिए)',
       'Scan to fold & laminate print',
       'स्कैन से मोड़ने व लेमिनेशन वाला प्रिंट',
       'Crop the front and back scan of a card, fix colour, and print it to fold and laminate like the Aadhaar print',
       'कार्ड के आगे-पीछे का स्कैन क्रॉप करें, रंग ठीक करें, और आधार प्रिंट की तरह मोड़कर लेमिनेशन के लिए प्रिंट करें',
       NULL,
       NULL,
       NULL,
       NULL,
       'New',
       'नया',
       'flip-horizontal-2',
       '#ff9500',
       'id card print front back both side aadhaar pan voter id driving licence ration card scan crop fold lamination pouch pvc card colour contrast आईडी कार्ड प्रिंट आगे पीछे दोनों तरफ़ मोड़ें लेमिनेशन स्कैन',
       'Duplicate ID (for Lamination) – Front & Back Card Print | Helper',
       'डुप्लीकेट आईडी (लेमिनेशन के लिए) – कार्ड आगे-पीछे प्रिंट | Helper',
       'Free tool to print both sides of an ID card on A4. Crop the front and back scan by its corners, fix brightness, contrast and colour, and print them side by side to cut, fold and laminate. No upload.',
       'आईडी कार्ड के दोनों तरफ़ A4 पर प्रिंट करने का फ्री टूल। आगे और पीछे का स्कैन कोनों से क्रॉप करें, चमक, कंट्रास्ट और रंग ठीक करें, और साथ-साथ प्रिंट करके काटें, मोड़ें और लेमिनेशन करें। कोई अपलोड नहीं।',
       'id card front back print, aadhaar both side print, card print for lamination, fold card print a4, scan crop card',
       NULL,
       '[{\"@context\":\"https://schema.org\",\"@type\":\"WebApplication\",\"name\":\"Duplicate ID (for Lamination)\",\"url\":\"id-card-print.html\",\"applicationCategory\":\"UtilitiesApplication\",\"operatingSystem\":\"Any\",\"inLanguage\":[\"en\",\"hi\"],\"description\":\"Free tool to print both sides of an ID card on A4. Crop the front and back scan by its corners, fix brightness, contrast and colour, and print them side by side to cut, fold and laminate. No upload.\",\"offers\":{\"@type\":\"Offer\",\"price\":\"0\",\"priceCurrency\":\"INR\"},\"isPartOf\":{\"@type\":\"WebSite\",\"name\":\"Helper\"}},{\"@context\":\"https://schema.org\",\"@type\":\"BreadcrumbList\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Helper\",\"item\":\"index.html\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Duplicate ID (for Lamination)\",\"item\":\"id-card-print.html\"}]},{\"@context\":\"https://schema.org\",\"@type\":\"FAQPage\",\"mainEntity\":[{\"@type\":\"Question\",\"name\":\"Are my scans uploaded?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"No. Everything happens in your browser, so your card never leaves your device.\"}},{\"@type\":\"Question\",\"name\":\"How do I fold the print?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"Cut along the outer line, then fold on the middle line with the printed sides outside. The front and back meet exactly back to back, ready for a 65 × 95 mm lamination pouch.\"}}]}]',
       '<h2>Front and back on one strip, ready to fold</h2><p>Add a scan or photo of the front and of the back of a card. Move the four corners onto the card and Helper straightens it to the real card shape. Fix brightness, contrast and colour, then print. Both sides sit next to each other with the fold line exactly in the middle of the A4 sheet, the same way the Aadhaar print does it.</p><h3>How to finish the card</h3><ul><li>Print on A4 at 100% scale.</li><li>Cut along the outer line, keeping both sides together as one strip.</li><li>Fold on the middle line with the printed sides outside. The front and back meet exactly back to back.</li><li>Put it in the middle of a 65 × 95 mm ID pouch, laminate and trim.</li></ul><h3>Frequently asked questions</h3><h4>Are my scans uploaded?</h4><p>No. Everything happens in your browser, so your card never leaves your device.</p><h4>Can I print someone else’s card?</h4><p>Only when the owner asked you to, for example at your e-Mitra or CSC counter. Do not change any detail and do not make fake cards.</p>',
       '<h2>आगे और पीछे एक पट्टी में, मोड़ने के लिए तैयार</h2><p>कार्ड के आगे और पीछे का स्कैन या फोटो डालें। चारों कोनों को कार्ड पर रखें, Helper उसे सीधा करके असली कार्ड के आकार में ले आता है। चमक, कंट्रास्ट और रंग ठीक करें, फिर प्रिंट करें। दोनों तरफ़ साथ-साथ छपती हैं और मोड़ने की लाइन A4 शीट के ठीक बीच में रहती है, बिल्कुल आधार प्रिंट की तरह।</p><h3>कार्ड कैसे तैयार करें</h3><ul><li>A4 पर 100% स्केल पर प्रिंट करें।</li><li>बाहर की लाइन पर काटें, दोनों हिस्से एक पट्टी में साथ रहें।</li><li>बीच की लाइन पर मोड़ें, छपी हुई तरफ़ बाहर रहे। आगे और पीछे ठीक पीठ से पीठ मिलेंगे।</li><li>65 × 95 mm के आईडी पाउच के बीच में रखें, लेमिनेशन करें और काटें।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मेरा स्कैन अपलोड होता है?</h4><p>नहीं। सब कुछ आपके ब्राउज़र में होता है, आपका कार्ड आपके डिवाइस से बाहर नहीं जाता।</p><h4>क्या मैं किसी और का कार्ड प्रिंट कर सकता हूँ?</h4><p>सिर्फ़ तब, जब कार्ड के मालिक ने कहा हो, जैसे आपके ई-मित्र या CSC काउंटर पर। कोई जानकारी न बदलें और नकली कार्ड न बनाएँ।</p>',
       0,
       0,
       (SELECT IFNULL(MAX(t.sort),0)+1 FROM tools t),
       1,
       NOW(),
       NOW(),
       NULL,
       NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `tools` WHERE `slug` = 'id-card-print');

-- PDF to JPG (/pdf-to-jpg)
INSERT INTO `tools` (`category_id`, `slug`, `view`, `name_en`, `name_hi`, `menu_sub_en`, `menu_sub_hi`, `desc_en`, `desc_hi`, `tile_title_en`, `tile_title_hi`, `tile_desc_en`, `tile_desc_hi`, `badge_en`, `badge_hi`, `icon`, `color`, `search_keywords`, `meta_title_en`, `meta_title_hi`, `meta_desc_en`, `meta_desc_hi`, `meta_keywords`, `og_image`, `schema_json`, `about_en`, `about_hi`, `is_featured`, `featured_sort`, `sort`, `is_active`, `created_at`, `updated_at`, `tips_en`, `tips_hi`)
SELECT (SELECT id FROM categories WHERE slug = 'pdf' LIMIT 1),
       'pdf-to-jpg',
       'pdf-to-jpg',
       'PDF to JPG',
       'PDF से JPG',
       'Every page or a selected area',
       'हर पेज या चुना हुआ हिस्सा',
       'Turn PDF pages into JPG pictures, or cut one area of a page out as a picture',
       'PDF के पेज को JPG फोटो बनाएँ, या पेज का एक हिस्सा काटकर फोटो बनाएँ',
       NULL,
       NULL,
       NULL,
       NULL,
       'New',
       'नया',
       'file-image',
       '#ff3b30',
       'pdf to jpg pdf to image pdf to png convert pdf pages to pictures extract page crop pdf area screenshot zip पीडीएफ से जेपीजी फोटो इमेज पेज',
       'PDF to JPG – Convert Every Page or a Selected Area, Free | Helper',
       'PDF से JPG – हर पेज या चुना हुआ हिस्सा फोटो में, फ्री | Helper',
       'Free PDF to JPG converter. Turn all or chosen pages of a PDF into JPG or PNG pictures at the DPI you need, download as one ZIP, or select an area of a page and save just that part. Works on your device, no upload.',
       'फ्री PDF से JPG कन्वर्टर। PDF के सभी या चुने हुए पेज को अपनी ज़रूरत की DPI पर JPG या PNG फोटो बनाएँ, एक ZIP में डाउनलोड करें, या पेज का कोई हिस्सा चुनकर सिर्फ़ वही सेव करें। आपके डिवाइस पर चलता है, कोई अपलोड नहीं।',
       'pdf to jpg, pdf to image, pdf to png, convert pdf pages to jpg, crop pdf to image, pdf page to photo',
       NULL,
       '[{\"@context\":\"https://schema.org\",\"@type\":\"WebApplication\",\"name\":\"PDF to JPG\",\"url\":\"pdf-to-jpg.html\",\"applicationCategory\":\"UtilitiesApplication\",\"operatingSystem\":\"Any\",\"inLanguage\":[\"en\",\"hi\"],\"description\":\"Free PDF to JPG converter. Turn all or chosen pages of a PDF into JPG or PNG pictures at the DPI you need, download as one ZIP, or select an area of a page and save just that part. Works on your device, no upload.\",\"offers\":{\"@type\":\"Offer\",\"price\":\"0\",\"priceCurrency\":\"INR\"},\"isPartOf\":{\"@type\":\"WebSite\",\"name\":\"Helper\"}},{\"@context\":\"https://schema.org\",\"@type\":\"BreadcrumbList\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Helper\",\"item\":\"index.html\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"PDF to JPG\",\"item\":\"pdf-to-jpg.html\"}]},{\"@context\":\"https://schema.org\",\"@type\":\"FAQPage\",\"mainEntity\":[{\"@type\":\"Question\",\"name\":\"Is my PDF uploaded?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"No. The PDF is opened in your browser and never leaves your device. Only the free PDF reader is downloaded once.\"}},{\"@type\":\"Question\",\"name\":\"Can I save only part of a page?\",\"acceptedAnswer\":{\"@type\":\"Answer\",\"text\":\"Yes. Choose Select area, draw a box on the page and download just that part, or the same part from every page as a ZIP.\"}}]}]',
       '<h2>Every page, or just the part you need</h2><p>Open a PDF and choose how you want it. <strong>Pages to JPG</strong> turns each page into its own picture: tick the pages or type a list like 1-3, 5, and download one picture or a ZIP of all of them. <strong>Select area</strong> lets you draw a box on a page, such as a photo, a signature or a table, and save only that part.</p><h3>Settings</h3><ul><li><strong>JPG or PNG</strong>: JPG makes smaller files, PNG keeps text perfectly sharp.</li><li><strong>DPI</strong>: 150 is good for forms and email, 300 for printing.</li><li><strong>Same area, all pages</strong> cuts the same box out of every page at once.</li></ul><h3>Frequently asked questions</h3><h4>Is my PDF uploaded?</h4><p>No. The PDF is opened in your browser and never leaves your device. Only the free PDF reader is downloaded once.</p><h4>Can I open a PDF with a password?</h4><p>Yes. Type the password when asked. For e-Aadhaar it is the first 4 letters of the name in capitals plus the year of birth.</p>',
       '<h2>हर पेज, या सिर्फ़ ज़रूरी हिस्सा</h2><p>PDF खोलें और तरीका चुनें। <strong>पेज से JPG</strong> हर पेज को अलग फोटो बनाता है: पेज पर टिक करें या 1-3, 5 जैसी लिस्ट लिखें, और एक फोटो या सबकी एक ZIP डाउनलोड करें। <strong>हिस्सा चुनें</strong> से पेज पर बॉक्स बनाकर, जैसे फोटो, साइन या टेबल, सिर्फ़ वही हिस्सा सेव करें।</p><h3>सेटिंग</h3><ul><li><strong>JPG या PNG</strong>: JPG की फ़ाइल छोटी बनती है, PNG में लिखावट बिल्कुल साफ़ रहती है।</li><li><strong>DPI</strong>: फ़ॉर्म और ईमेल के लिए 150, प्रिंट के लिए 300।</li><li><strong>यही हिस्सा, सभी पेज</strong> हर पेज से एक ही बॉक्स एक साथ काट देता है।</li></ul><h3>अक्सर पूछे जाने वाले सवाल</h3><h4>क्या मेरी PDF अपलोड होती है?</h4><p>नहीं। PDF आपके ब्राउज़र में खुलती है और आपके डिवाइस से बाहर नहीं जाती। सिर्फ़ फ्री PDF रीडर एक बार डाउनलोड होता है।</p><h4>क्या पासवर्ड वाली PDF खुलेगी?</h4><p>हाँ। पूछने पर पासवर्ड डालें। ई-आधार के लिए नाम के पहले 4 अक्षर CAPITAL में और जन्म का साल।</p>',
       0,
       0,
       (SELECT IFNULL(MAX(t.sort),0)+1 FROM tools t),
       1,
       NOW(),
       NOW(),
       NULL,
       NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `tools` WHERE `slug` = 'pdf-to-jpg');
