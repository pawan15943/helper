{{-- home-loan-eligibility-calculator — own page; inputs below, maths in public/js/tools/calc.js ("elig"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'elig',
    'sub_en' => 'See how much home loan you may get from your monthly income and the EMIs you already pay.',
    'sub_hi' => 'अपनी महीने की आय और चल रही EMI से जानें कि आपको कितना होम लोन मिल सकता है।',
    'items' => [
        ['field', ['id' => 'income', 'en' => 'Monthly income (in hand)', 'hi' => 'महीने की आय (हाथ में)', 'kind' => 'money', 'pre' => '₹', 'min' => 10000, 'max' => 1000000, 'step' => 1000, 'value' => 60000, 'help_en' => 'Add a co-applicant’s income here to get a bigger loan.', 'help_hi' => 'बड़ा लोन चाहिए तो सह-आवेदक की आय भी यहाँ जोड़ें।']],
        ['field', ['id' => 'emis', 'en' => 'EMIs you already pay', 'hi' => 'पहले से चल रही EMI', 'kind' => 'money', 'pre' => '₹', 'min' => 0, 'max' => 500000, 'step' => 500, 'value' => 0]],
        ['field', ['id' => 'rate', 'en' => 'Interest rate', 'hi' => 'ब्याज दर', 'kind' => 'pct', 'suf_en' => '% per year', 'suf_hi' => '% सालाना', 'min' => 6, 'max' => 15, 'step' => 0.05, 'value' => 8.5]],
        ['field', ['id' => 'years', 'en' => 'Loan period', 'hi' => 'लोन अवधि', 'kind' => 'num', 'suf_en' => 'years', 'suf_hi' => 'साल', 'min' => 5, 'max' => 30, 'step' => 1, 'value' => 20]],
        ['choice', ['id' => 'foir', 'en' => 'Part of income for EMI', 'hi' => 'आय का कितना हिस्सा EMI में', 'value' => '50', 'options' => [['40', '40%', '40%'], ['50', '50%', '50%'], ['60', '60%', '60%']]]],
    ],
])
