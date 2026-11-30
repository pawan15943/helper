{{-- bmi-calculator — own page; inputs below, maths in public/js/tools/calc.js ("bmi"), SEO text in the tools table. --}}
@extends('partials.calc-page', [
    'calc' => 'bmi',
    'sub_en' => 'Check your Body Mass Index (BMI) and the healthy weight for your height — in cm or feet and inches.',
    'sub_hi' => 'अपना BMI और अपनी लंबाई के हिसाब से सही वज़न जानें — सेंटीमीटर या फ़ुट-इंच में।',
    'items' => [
        ['field', ['id' => 'weight', 'en' => 'Weight', 'hi' => 'वज़न', 'kind' => 'num', 'suf_en' => 'kg', 'suf_hi' => 'किलो', 'min' => 20, 'max' => 200, 'step' => 0.5, 'value' => 70]],
        ['choice', ['id' => 'hunit', 'en' => 'Height in', 'hi' => 'लंबाई किसमें', 'value' => 'ft', 'options' => [['ft', 'Feet & inches', 'फ़ुट व इंच'], ['cm', 'Centimetres', 'सेंटीमीटर']]]],
        ['field', ['id' => 'ft', 'en' => 'Height (feet)', 'hi' => 'लंबाई (फ़ुट)', 'kind' => 'num', 'suf_en' => 'ft', 'suf_hi' => 'फ़ुट', 'min' => 3, 'max' => 7, 'step' => 1, 'value' => 5, 'show' => 'hunit=ft']],
        ['field', ['id' => 'inch', 'en' => 'and inches', 'hi' => 'और इंच', 'kind' => 'num', 'suf_en' => 'in', 'suf_hi' => 'इंच', 'min' => 0, 'max' => 11, 'step' => 1, 'value' => 6, 'show' => 'hunit=ft']],
        ['field', ['id' => 'cm', 'en' => 'Height', 'hi' => 'लंबाई', 'kind' => 'num', 'suf_en' => 'cm', 'suf_hi' => 'सेमी', 'min' => 100, 'max' => 220, 'step' => 1, 'value' => 168, 'show' => 'hunit=cm']],
    ],
])
