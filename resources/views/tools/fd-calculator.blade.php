{{-- fd-calculator — own page; inputs below, maths in public/js/tools/calc.js ("fd"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'fd',
    'sub_en' => 'Find the maturity amount and interest on a bank or post office fixed deposit (FD).',
    'sub_hi' => 'बैंक या पोस्ट ऑफ़िस की फ़िक्स्ड डिपॉज़िट (FD) पर मैच्योरिटी रकम और ब्याज जानें।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Deposit amount', 'hi' => 'जमा राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 1000, 'max' => 10000000, 'step' => 1000, 'value' => 100000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 12, 'step' => 0.05, 'value' => 7]],
        ['field', ['id' => 'years', 'en' => 'Years', 'hi' => 'साल', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 0, 'max' => 10, 'step' => 1, 'value' => 5]],
        ['field', ['id' => 'months', 'en' => 'Months', 'hi' => 'महीने', 'kind' => 'num', 'suf_en' => 'months', 'suf_hi' => 'महीने', 'min' => 0, 'max' => 11, 'step' => 1, 'value' => 0]],
        ['choice', ['id' => 'freq', 'en' => 'Interest added', 'hi' => 'ब्याज जुड़ता है', 'value' => '4', 'options' => [['12', 'Monthly', 'हर महीने'], ['4', 'Quarterly', 'हर 3 महीने'], ['2', 'Half-yearly', 'हर 6 महीने'], ['1', 'Yearly', 'साल में एक बार']]]],
    ],
])
