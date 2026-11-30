{{-- rd-calculator — own page; inputs below, maths in public/js/tools/calc.js ("rd"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'rd',
    'sub_en' => 'Find the maturity amount of a bank or post office recurring deposit (RD).',
    'sub_hi' => 'बैंक या पोस्ट ऑफ़िस की रेकरिंग डिपॉज़िट (RD) की मैच्योरिटी रकम जानें।',
    'items' => [
        ['field', ['id' => 'monthly', 'en' => 'Monthly deposit', 'hi' => 'हर महीने जमा', 'kind' => 'money', 'pre' => '₹', 'min' => 100, 'max' => 100000, 'step' => 100, 'value' => 5000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 12, 'step' => 0.05, 'value' => 6.7]],
        ['field', ['id' => 'months', 'en' => 'Time period', 'hi' => 'अवधि', 'kind' => 'num', 'suf_en' => 'months', 'suf_hi' => 'महीने', 'min' => 6, 'max' => 120, 'step' => 1, 'value' => 60, 'help_en' => 'Post office RD runs 60 months (5 years).', 'help_hi' => 'पोस्ट ऑफ़िस RD 60 महीने (5 साल) की होती है।']],
    ],
])
