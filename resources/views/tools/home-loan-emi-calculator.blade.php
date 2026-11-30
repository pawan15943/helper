{{-- home-loan-emi-calculator — own page; inputs below, maths in public/js/tools/calc.js ("emi"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'emi',
    'sub_en' => 'Find your monthly home loan EMI, total interest and the year-wise schedule. Change the amount, rate or years and the answer updates at once.',
    'sub_hi' => 'अपने होम लोन की हर महीने की EMI, कुल ब्याज और साल-दर-साल हिसाब जानें। राशि, दर या साल बदलें, जवाब तुरंत बदल जाएगा।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Home loan amount', 'hi' => 'होम लोन राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 100000, 'max' => 50000000, 'step' => 100000, 'value' => 2500000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 5, 'max' => 15, 'step' => 0.05, 'value' => 8.5]],
        ['field', ['id' => 'years', 'en' => 'Loan period', 'hi' => 'लोन अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 1, 'max' => 30, 'step' => 1, 'value' => 20]],
    ],
])
