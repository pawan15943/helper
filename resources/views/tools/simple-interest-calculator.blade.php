{{-- simple-interest-calculator — own page; inputs below, maths in public/js/tools/calc.js ("si"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'si',
    'sub_en' => 'Work out simple interest (sadharan byaj) — in % per year, or the local way in rupees per hundred per month.',
    'sub_hi' => 'साधारण ब्याज निकालें — % सालाना में, या रुपये सैकड़ा महीना के हिसाब से।',
    'items' => [
        ['choice', ['id' => 'rtype', 'en' => 'How is the interest rate given?', 'hi' => 'ब्याज दर कैसे बताई गई है?', 'value' => 'year', 'options' => [['year', '% per year', '% सालाना'], ['month', '₹ per ₹100 a month', 'रुपये सैकड़ा महीना']]]],
        ['field', ['id' => 'amount', 'en' => 'Principal (amount given)', 'hi' => 'मूलधन (दी गई रकम)', 'kind' => 'money', 'pre' => '₹', 'min' => 1000, 'max' => 10000000, 'step' => 1000, 'value' => 100000]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate (% per year)', 'hi' => 'ब्याज दर (% सालाना)', 'kind' => 'pct', 'suf_en' => '% a year', 'suf_hi' => '% सालाना', 'min' => 1, 'max' => 40, 'step' => 0.5, 'value' => 12, 'show' => 'rtype=year']],
        ['field', ['id' => 'rateM', 'en' => 'Rupees per ₹100 per month', 'hi' => 'रुपये सैकड़ा महीना', 'kind' => 'num', 'suf_en' => '₹ per ₹100', 'suf_hi' => 'रु. सैकड़ा', 'min' => 0.25, 'max' => 5, 'step' => 0.25, 'value' => 1, 'show' => 'rtype=month', 'help_en' => 'Example: “2 rupaye saikda” means ₹2 interest on every ₹100 each month (24% a year).', 'help_hi' => 'उदाहरण: “2 रुपये सैकड़ा” मतलब हर ₹100 पर हर महीने ₹2 ब्याज (24% सालाना)।']],
        ['field', ['id' => 'years', 'en' => 'Years', 'hi' => 'साल', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 0, 'max' => 20, 'step' => 1, 'value' => 1]],
        ['field', ['id' => 'months', 'en' => 'Months', 'hi' => 'महीने', 'kind' => 'num', 'suf_en' => 'months', 'suf_hi' => 'महीने', 'min' => 0, 'max' => 11, 'step' => 1, 'value' => 0]],
        ['field', ['id' => 'days', 'en' => 'Days', 'hi' => 'दिन', 'kind' => 'num', 'suf_en' => 'days', 'suf_hi' => 'दिन', 'min' => 0, 'max' => 30, 'step' => 1, 'value' => 0, 'slider' => false]],
    ],
])
