{{-- personal-loan-emi-calculator — own page; inputs below, maths in public/js/tools/calc.js ("emi"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'emi',
    'sub_en' => 'Check the monthly EMI and total interest of a personal loan before you take it.',
    'sub_hi' => 'पर्सनल लोन लेने से पहले उसकी हर महीने की EMI और कुल ब्याज देख लें।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Personal loan amount', 'hi' => 'पर्सनल लोन राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 10000, 'max' => 4000000, 'step' => 10000, 'value' => 300000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 8, 'max' => 36, 'step' => 0.05, 'value' => 12]],
        ['field', ['id' => 'years', 'en' => 'Loan period', 'hi' => 'लोन अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 0.5, 'max' => 7, 'step' => 0.5, 'value' => 3]],
    ],
])
