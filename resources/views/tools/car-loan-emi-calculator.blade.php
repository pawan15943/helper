{{-- car-loan-emi-calculator — own page; inputs below, maths in public/js/tools/calc.js ("emi"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'emi',
    'sub_en' => 'Find the monthly EMI for a new or used car loan, and the total interest you will pay.',
    'sub_hi' => 'नई या पुरानी कार के लोन की हर महीने की EMI और कुल ब्याज जानें।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Car loan amount', 'hi' => 'कार लोन राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 50000, 'max' => 5000000, 'step' => 10000, 'value' => 800000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 6, 'max' => 18, 'step' => 0.05, 'value' => 9]],
        ['field', ['id' => 'years', 'en' => 'Loan period', 'hi' => 'लोन अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 1, 'max' => 8, 'step' => 1, 'value' => 5]],
    ],
])
