{{-- emi-calculator — own page; inputs below, maths in public/js/tools/calc.js ("emi"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'emi',
    'sub_en' => 'Work out the EMI of any loan — bike, gold, business or education loan. See how much interest you pay in total.',
    'sub_hi' => 'किसी भी लोन की EMI निकालें — बाइक, गोल्ड, बिज़नेस या एजुकेशन लोन। देखें कुल कितना ब्याज देना होगा।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Loan amount', 'hi' => 'लोन राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 10000, 'max' => 10000000, 'step' => 10000, 'value' => 500000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 30, 'step' => 0.05, 'value' => 10.5]],
        ['field', ['id' => 'years', 'en' => 'Loan period', 'hi' => 'लोन अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 0.5, 'max' => 30, 'step' => 0.5, 'value' => 5]],
    ],
])
