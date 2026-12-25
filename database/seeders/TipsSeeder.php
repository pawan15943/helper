<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

/** Short "how to use" tips shown as colourful chips above each tool. Safe to re-run (only fills empty tips). */
class TipsSeeder extends Seeder
{
    private const TIPS = [
        'passport-photo-maker' => [
            ["📸 Plain light wall, face straight to the camera", "📸 सादी हल्की दीवार के सामने, सीधे कैमरे में देखें"],
            ["📐 Crop is 35×45 mm, the Indian passport size", "📐 क्रॉप 35×45 मिमी है, यही भारतीय पासपोर्ट साइज़ है"],
            ["🖨️ Print at 100% / Actual size, never “Fit to page”", "🖨️ प्रिंट में 100% / Actual size चुनें, “Fit to page” नहीं"],
            ["✂️ Turn on cut lines to trim photos neatly", "✂️ फोटो सीधी काटने के लिए कट लाइन चालू करें"],
            ["🔒 Your photo never leaves your phone", "🔒 आपकी फोटो फ़ोन से बाहर नहीं जाती"],
        ],
        'photo-signature-resize' => [
            ["🎯 Type the KB the form asks for, e.g. 50", "🎯 फॉर्म जितना KB माँगे वही लिखें, जैसे 50"],
            ["✍️ Sign on white paper with a dark pen, then take a photo", "✍️ सफ़ेद कागज़ पर गहरे पेन से साइन करें, फिर फोटो लें"],
            ["📏 Check width × height in the form before saving", "📏 सेव करने से पहले फॉर्म की चौड़ाई × ऊँचाई मिलाएँ"],
            ["⬇️ Download JPG and upload it straight to the portal", "⬇️ JPG डाउनलोड करें और सीधे पोर्टल पर अपलोड करें"],
        ],
        'compress-image' => [
            ["🎯 Choose the exact KB you need", "🎯 जितना KB चाहिए वही चुनें"],
            ["🖼️ Smaller KB means a little less sharpness, so check the preview", "🖼️ KB कम होने पर क्वालिटी थोड़ी घटती है, प्रीव्यू देख लें"],
            ["📦 Many photos? Add them together and download as ZIP", "📦 कई फोटो हैं? साथ जोड़ें और ZIP में डाउनलोड करें"],
        ],
        'a4-print' => [
            ["🪪 Add the front first, then the back of the card", "🪪 पहले कार्ड का आगे का हिस्सा, फिर पीछे का जोड़ें"],
            ["📏 Cards print in true size (CR80, 85.6 × 54 mm)", "📏 कार्ड असली साइज़ (CR80, 85.6 × 54 मिमी) में छपते हैं"],
            ["🖨️ Print at 100% scale on A4 and cut along the lines", "🖨️ A4 पर 100% स्केल में प्रिंट करें और लाइन पर काटें"],
            ["🔒 Aadhaar and card images stay on your device", "🔒 आधार व कार्ड की फोटो आपके डिवाइस पर ही रहती हैं"],
        ],
        'photo-sheet-print' => [
            ["🧩 Pick a layout: 4×6 or A4, with 6 to 32 photos", "🧩 लेआउट चुनें: 4×6 या A4, 6 से 32 फोटो"],
            ["🖨️ Print at 100% / Actual size for exact photo size", "🖨️ सही साइज़ के लिए 100% / Actual size में प्रिंट करें"],
            ["📄 Download PDF for shops, JPG for sharing", "📄 दुकान के लिए PDF, भेजने के लिए JPG डाउनलोड करें"],
        ],
        'compress-pdf' => [
            ["🎯 Pick a target: 100 KB, 200 KB, 500 KB or your own", "🎯 टारगेट चुनें: 100 KB, 200 KB, 500 KB या अपना साइज़"],
            ["🔍 Scanned PDFs shrink the most", "🔍 स्कैन की हुई PDF सबसे ज़्यादा छोटी होती है"],
            ["👀 Open the result once to check it is readable", "👀 नतीजा एक बार खोलकर देख लें कि साफ़ पढ़ने में आता है"],
        ],
        'image-to-pdf' => [
            ["🖼️ Add photos in the order you want pages", "🖼️ फोटो उसी क्रम में जोड़ें जिस क्रम में पेज चाहिए"],
            ["↕️ Drag to change the order before you make the PDF", "↕️ PDF बनाने से पहले खींचकर क्रम बदलें"],
            ["📄 A4 page size is best for forms and uploads", "📄 फॉर्म व अपलोड के लिए A4 पेज साइज़ सबसे सही है"],
        ],
        'pdf-tools' => [
            ["🧷 Merge: add PDFs and move them into order", "🧷 जोड़ना: PDF जोड़ें और क्रम में लगाएँ"],
            ["✂️ Split: pick page ranges like 1-3, 5", "✂️ अलग करना: पेज रेंज लिखें, जैसे 1-3, 5"],
            ["🔄 Rotate sideways pages before saving", "🔄 सेव करने से पहले टेढ़े पेज घुमा लें"],
        ],
        'pdf-manager' => [
            ["↔️ Drag a page thumbnail to move it", "↔️ पेज की थंबनेल खींचकर उसकी जगह बदलें"],
            ["🗑️ Remove blank or extra pages with the remove icon", "🗑️ खाली या फ़ालतू पेज रिमूव आइकन से हटाएँ"],
            ["📏 Use Resize to make all pages the same A4 size", "📏 सभी पेज एक जैसे A4 बनाने के लिए Resize इस्तेमाल करें"],
        ],
        'doc-to-pdf' => [
            ["📝 Works with .docx files", "📝 .docx फ़ाइलों के साथ चलता है"],
            ["🔤 Fonts you do not have may look a little different", "🔤 जो फ़ॉन्ट आपके पास नहीं हैं वे थोड़े अलग दिख सकते हैं"],
            ["👀 Check the preview before downloading", "👀 डाउनलोड से पहले प्रीव्यू देख लें"],
        ],
        'pdf-to-word' => [
            ["📄 Text PDFs convert best; scans may need typing", "📄 टेक्स्ट वाली PDF सबसे अच्छी बदलती है; स्कैन में टाइपिंग लग सकती है"],
            ["✏️ Fix tables and spacing in Word after converting", "✏️ बदलने के बाद टेबल व स्पेस Word में ठीक करें"],
            ["🔒 Your file stays on your device", "🔒 आपकी फ़ाइल आपके डिवाइस पर ही रहती है"],
        ],
        'english-to-hindi-typing' => [
            ["⌨️ Type Hindi in English letters, e.g. “namaste”", "⌨️ हिंदी को अंग्रेज़ी अक्षरों में लिखें, जैसे “namaste”"],
            ["👆 Tap a word to choose another Hindi spelling", "👆 दूसरी हिंदी वर्तनी चुनने के लिए शब्द पर टैप करें"],
            ["{ } Put English words inside { } to keep them as they are", "{ } अंग्रेज़ी शब्द जैसे के तैसे रखने के लिए उन्हें { } में लिखें"],
            ["📋 Use one-click copy to paste into any form", "📋 किसी भी फॉर्म में डालने के लिए एक क्लिक में कॉपी करें"],
            ["✏️ You can edit the text freely before copying", "✏️ कॉपी करने से पहले टेक्स्ट में बदलाव कर सकते हैं"],
            ["🌐 Needs internet: typed words go to Google for suggestions", "🌐 इंटरनेट चाहिए: सुझाव के लिए टाइप किए शब्द Google को जाते हैं"],
        ],
        'shok-sandesh' => [
            ["🎨 Pick one of 4 designs; all print in black and white", "🎨 4 में से एक डिज़ाइन चुनें; सब ब्लैक एंड व्हाइट छपते हैं"],
            ["⌨️ Type in English, press space and it becomes Hindi", "⌨️ English में लिखें, space दबाते ही हिंदी बन जाएगा"],
            ["📅 Pick dates; the day (वार) is written by itself", "📅 तारीख चुनें; वार अपने आप लिखा जाता है"],
            ["🖨️ Print on A4, landscape, at 100% and cut on the lines", "🖨️ A4 पर आड़ा (Landscape), 100% पर प्रिंट करें और लाइनों पर काटें"],
        ],
        'compress-video' => [
            ["🎬 MP4 works best", "🎬 MP4 सबसे अच्छा चलता है"],
            ["⏳ Long videos take time, so keep this tab open", "⏳ लंबे वीडियो में समय लगता है, यह टैब खुला रखें"],
            ["📉 Pick a smaller size if the upload limit is low", "📉 अपलोड की सीमा कम हो तो छोटा साइज़ चुनें"],
        ],
    ];

    public function run(): void
    {
        foreach (self::TIPS as $slug => $pairs) {
            $tool = Tool::where('slug', $slug)->first();
            if (!$tool || $tool->tips_en) continue;
            $tool->update([
                'tips_en' => implode("\n", array_column($pairs, 0)),
                'tips_hi' => implode("\n", array_column($pairs, 1)),
            ]);
        }
    }
}
