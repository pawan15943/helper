{{-- ppf-calculator — own page; inputs below, maths in public/js/tools/calc.js ("ppf"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'ppf',
    'sub_en' => 'See how much your Public Provident Fund (PPF) account will give you at maturity — tax-free.',
    'sub_hi' => 'अपने PPF खाते में मैच्योरिटी पर कितना मिलेगा, जानें — टैक्स-फ़्री।',
    'items' => [
        ['field', ['id' => 'yearly', 'en' => 'Deposit every year', 'hi' => 'हर साल जमा', 'kind' => 'money', 'pre' => '₹', 'min' => 500, 'max' => 150000, 'step' => 500, 'value' => 150000, 'help_en' => 'Minimum ₹500, maximum ₹1,50,000 a year.', 'help_hi' => 'साल में कम से कम ₹500, ज़्यादा से ज़्यादा ₹1,50,000।']],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 5, 'max' => 10, 'step' => 0.05, 'value' => 7.1]],
        ['field', ['id' => 'years', 'en' => 'Time period', 'hi' => 'अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 15, 'max' => 50, 'step' => 5, 'value' => 15]],
    ],
])
