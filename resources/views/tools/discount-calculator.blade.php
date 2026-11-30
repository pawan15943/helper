{{-- discount-calculator — own page; inputs below, maths in public/js/tools/calc.js ("disc"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'disc',
    'sub_en' => 'See the final price after a discount and how much you save — also for “extra % off” offers.',
    'sub_hi' => 'छूट के बाद असली कीमत और आपकी बचत देखें — “अतिरिक्त % छूट” वाले ऑफ़र के लिए भी।',
    'items' => [
        ['field', ['id' => 'price', 'en' => 'Price (MRP)', 'hi' => 'कीमत (MRP)', 'kind' => 'money', 'pre' => '₹', 'min' => 10, 'max' => 1000000, 'step' => 10, 'value' => 2000, 'slider' => false]],
        ['field', ['id' => 'd1', 'en' => 'Discount', 'hi' => 'छूट', 'kind' => 'pct', 'suf_en' => '% off', 'suf_hi' => '% छूट', 'min' => 0, 'max' => 90, 'step' => 1, 'value' => 20]],
        ['field', ['id' => 'd2', 'en' => 'Extra discount (optional)', 'hi' => 'अतिरिक्त छूट (ज़रूरी नहीं)', 'kind' => 'pct', 'suf_en' => '% off', 'suf_hi' => '% छूट', 'min' => 0, 'max' => 90, 'step' => 1, 'value' => 0]],
    ],
])
