{{-- lumpsum-calculator — own page; inputs below, maths in public/js/tools/calc.js ("lump"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'lump',
    'sub_en' => 'See what a one-time investment can grow to over the years.',
    'sub_hi' => 'एक बार के निवेश की रकम कुछ सालों में कितनी हो सकती है, जानें।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Amount you invest once', 'hi' => 'एक बार निवेश राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 1000, 'max' => 10000000, 'step' => 1000, 'value' => 100000]],
        ['field', ['id' => 'rate', 'en' => 'Expected return', 'hi' => 'अनुमानित रिटर्न', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 30, 'step' => 0.5, 'value' => 12]],
        ['field', ['id' => 'years', 'en' => 'Time period', 'hi' => 'अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 1, 'max' => 40, 'step' => 1, 'value' => 10]],
    ],
])
