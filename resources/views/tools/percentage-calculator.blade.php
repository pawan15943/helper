{{-- percentage-calculator — own page; inputs below, maths in public/js/tools/calc.js ("pct"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'pct',
    'sub_en' => 'Work out percentages in one tap: % of a number, what % one number is of another, and % increase or decrease.',
    'sub_hi' => 'प्रतिशत तुरंत निकालें: किसी संख्या का %, एक संख्या दूसरी का कितना % है, और % बढ़ोतरी या कमी।',
    'items' => [
        ['choice', ['id' => 'mode', 'en' => 'What do you want to find?', 'hi' => 'आप क्या निकालना चाहते हैं?', 'value' => 'of', 'options' => [['of', 'X% of a number', 'संख्या का X%'], ['what', 'X is what % of Y', 'X, Y का कितना %'], ['change', '% increase / decrease', '% बढ़ोतरी / कमी']]]],
        ['field', ['id' => 'p1', 'en' => 'Percent', 'hi' => 'प्रतिशत', 'kind' => 'num', 'suf_en' => '%', 'suf_hi' => '%', 'min' => 0, 'max' => 100, 'step' => 1, 'value' => 20, 'show' => 'mode=of']],
        ['field', ['id' => 'v1', 'en' => 'Of the number', 'hi' => 'इस संख्या का', 'kind' => 'num', 'suf_en' => '', 'suf_hi' => '', 'min' => 0, 'max' => 100000, 'step' => 1, 'value' => 5000, 'slider' => false, 'show' => 'mode=of']],
        ['field', ['id' => 'p2', 'en' => 'Number', 'hi' => 'संख्या', 'kind' => 'num', 'suf_en' => '', 'suf_hi' => '', 'min' => 0, 'max' => 1000, 'step' => 1, 'value' => 45, 'slider' => false, 'show' => 'mode=what']],
        ['field', ['id' => 'v2', 'en' => 'Out of (total)', 'hi' => 'कुल में से', 'kind' => 'num', 'suf_en' => '', 'suf_hi' => '', 'min' => 0, 'max' => 1000, 'step' => 1, 'value' => 60, 'slider' => false, 'show' => 'mode=what']],
        ['field', ['id' => 'from', 'en' => 'Old value', 'hi' => 'पुरानी संख्या', 'kind' => 'num', 'suf_en' => '', 'suf_hi' => '', 'min' => 0, 'max' => 100000, 'step' => 1, 'value' => 500, 'slider' => false, 'show' => 'mode=change']],
        ['field', ['id' => 'to', 'en' => 'New value', 'hi' => 'नई संख्या', 'kind' => 'num', 'suf_en' => '', 'suf_hi' => '', 'min' => 0, 'max' => 100000, 'step' => 1, 'value' => 650, 'slider' => false, 'show' => 'mode=change']],
    ],
])
