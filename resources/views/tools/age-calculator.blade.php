{{-- age-calculator — own page; inputs below, maths in public/js/tools/calc.js ("age"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'age',
    'sub_en' => 'Find your exact age in years, months and days on any date — useful for forms, exams and job age limits.',
    'sub_hi' => 'किसी भी तारीख पर अपनी सही उम्र साल, महीने और दिन में जानें — फ़ॉर्म, परीक्षा और नौकरी की आयु सीमा के लिए।',
    'items' => [
        ['field', ['id' => 'dob', 'en' => 'Date of birth', 'hi' => 'जन्म तिथि', 'kind' => 'date', 'value' => '1965-08-15', 'slider' => false]],
        ['field', ['id' => 'on', 'en' => 'Age on this date', 'hi' => 'इस तारीख को उम्र', 'kind' => 'date', 'value' => '', 'slider' => false, 'help_en' => 'Today is filled in. For a form, put the cut-off date given in the notice.', 'help_hi' => 'आज की तारीख भरी है। फ़ॉर्म के लिए विज्ञापन में दी गई कट-ऑफ़ तारीख डालें।']],
    ],
])
