{{-- compound-interest-calculator — own page; inputs below, maths in public/js/tools/calc.js ("ci"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'ci',
    'sub_en' => 'Work out compound interest (chakravriddhi byaj) on any amount, added yearly, half-yearly, quarterly or monthly.',
    'sub_hi' => 'किसी भी रकम पर चक्रवृद्धि ब्याज निकालें — सालाना, छमाही, तिमाही या मासिक।',
    'items' => [
        ['field', ['id' => 'amount', 'en' => 'Principal', 'hi' => 'मूलधन', 'kind' => 'money', 'pre' => '₹', 'min' => 1000, 'max' => 10000000, 'step' => 1000, 'value' => 100000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 30, 'step' => 0.05, 'value' => 8]],
        ['field', ['id' => 'years', 'en' => 'Time', 'hi' => 'समय', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 1, 'max' => 40, 'step' => 1, 'value' => 5]],
        ['choice', ['id' => 'freq', 'en' => 'Interest added', 'hi' => 'ब्याज जुड़ता है', 'value' => '1', 'options' => [['1', 'Yearly', 'सालाना'], ['2', 'Half-yearly', 'छमाही'], ['4', 'Quarterly', 'तिमाही'], ['12', 'Monthly', 'मासिक']]]],
    ],
])
