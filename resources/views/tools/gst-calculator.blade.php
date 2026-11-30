{{-- gst-calculator — own page; inputs below, maths in public/js/tools/calc.js ("gst"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'gst',
    'sub_en' => 'Add GST to a price or take GST out of a price, with the CGST and SGST split.',
    'sub_hi' => 'किसी कीमत में GST जोड़ें या कीमत से GST निकालें — CGST और SGST अलग-अलग।',
    'items' => [
        ['choice', ['id' => 'mode', 'en' => 'What do you want?', 'hi' => 'आप क्या करना चाहते हैं?', 'value' => 'add', 'options' => [['add', 'Add GST', 'GST जोड़ें'], ['remove', 'Remove GST', 'GST निकालें']]]],
        ['field', ['id' => 'amount', 'en' => 'Amount', 'hi' => 'राशि', 'kind' => 'money', 'pre' => '₹', 'min' => 100, 'max' => 1000000, 'step' => 100, 'value' => 10000, 'slider' => false]],
        ['choice', ['id' => 'rate', 'en' => 'GST rate', 'hi' => 'GST दर', 'value' => '18', 'options' => [['3', '3%', '3%'], ['5', '5%', '5%'], ['12', '12%', '12%'], ['18', '18%', '18%'], ['28', '28%', '28%'], ['40', '40%', '40%'], ['other', 'Other', 'अन्य']]]],
        ['field', ['id' => 'custom', 'en' => 'Other GST rate', 'hi' => 'अन्य GST दर', 'kind' => 'pct', 'suf_en' => '%', 'suf_hi' => '%', 'min' => 0, 'max' => 100, 'step' => 0.25, 'value' => 0.25, 'slider' => false, 'show' => 'rate=other']],
    ],
])
