{{-- sip-calculator — own page; inputs below, maths in public/js/tools/calc.js ("sip"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'sip',
    'sub_en' => 'See how much your monthly SIP in mutual funds can grow, with an optional yearly increase.',
    'sub_hi' => 'महीने की SIP म्यूचुअल फ़ंड में कितनी बढ़ सकती है, जानें — हर साल बढ़ोतरी के साथ भी।',
    'items' => [
        ['field', ['id' => 'monthly', 'en' => 'Monthly SIP amount', 'hi' => 'हर महीने SIP राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 500, 'max' => 200000, 'step' => 500, 'value' => 5000]],
        ['field', ['id' => 'rate', 'en' => 'Expected return', 'hi' => 'अनुमानित रिटर्न', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 30, 'step' => 0.5, 'value' => 12]],
        ['field', ['id' => 'years', 'en' => 'Time period', 'hi' => 'अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 1, 'max' => 40, 'step' => 1, 'value' => 10]],
        ['field', ['id' => 'step', 'en' => 'Increase SIP every year by (optional)', 'hi' => 'हर साल SIP बढ़ाएँ (ज़रूरी नहीं)', 'kind' => 'pct', 'suf_en' => '%', 'suf_hi' => '%', 'min' => 0, 'max' => 50, 'step' => 1, 'value' => 0]],
    ],
])
