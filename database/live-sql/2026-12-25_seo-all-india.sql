-- Helper: home page SEO for all-India search (title + description in English and Hindi)
-- Re-runnable. Paste in phpMyAdmin (SQL tab) on the live database, after uploading the code.
-- Only these two settings change; every other setting stays as it is.

SET NAMES utf8mb4;

UPDATE `settings` SET
  `value_en` = 'Free CSC & e-Mitra Tools: Photo Resize, PDF, Hindi Typing | Helper',
  `value_hi` = 'CSC व ई-मित्र के मुफ़्त टूल्स: फोटो रिसाइज़, PDF, हिंदी टाइपिंग | Helper',
  `updated_at` = NOW()
WHERE `key` = 'home_meta_title';

UPDATE `settings` SET
  `value_en` = 'Free online tools for CSC, e-Mitra and cyber cafés across India: resize photo and signature to exact KB, passport photos, A4 ID print, PDF tools, Hindi typing.',
  `value_hi` = 'पूरे भारत के CSC, ई-मित्र और साइबर कैफ़े के लिए मुफ़्त टूल्स: फोटो व सिग्नेचर सही KB में, पासपोर्ट फोटो, A4 ID प्रिंट, PDF और हिंदी टाइपिंग।',
  `updated_at` = NOW()
WHERE `key` = 'home_meta_desc';

-- Check: both rows should show the new text
SELECT `key`, `value_en`, `value_hi` FROM `settings` WHERE `key` IN ('home_meta_title', 'home_meta_desc');
