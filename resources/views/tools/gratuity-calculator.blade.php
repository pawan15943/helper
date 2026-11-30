{{-- gratuity-calculator — own page; inputs below, maths in public/js/tools/calc.js ("grat"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'grat',
    'sub_en' => 'Find the gratuity you will get when you leave a job or retire, under the Payment of Gratuity Act.',
    'sub_hi' => 'नौकरी छोड़ने या रिटायर होने पर ग्रेच्युटी कितनी मिलेगी, जानें — ग्रेच्युटी भुगतान अधिनियम के अनुसार।',
    'items' => [
        ['field', ['id' => 'salary', 'en' => 'Last monthly salary (basic + DA)', 'hi' => 'आखिरी महीने की सैलरी (बेसिक + DA)', 'kind' => 'money', 'pre' => '₹', 'min' => 5000, 'max' => 500000, 'step' => 500, 'value' => 40000]],
        ['field', ['id' => 'years', 'en' => 'Years of service', 'hi' => 'नौकरी के साल', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 1, 'max' => 40, 'step' => 1, 'value' => 10]],
        ['field', ['id' => 'months', 'en' => 'Extra months', 'hi' => 'अतिरिक्त महीने', 'kind' => 'num', 'suf_en' => 'months', 'suf_hi' => 'महीने', 'min' => 0, 'max' => 11, 'step' => 1, 'value' => 0]],
    ],
])
