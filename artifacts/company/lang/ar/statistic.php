<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    */

    'name' => 'إحصائية',
    'singular' => 'إحصائية',
    'plural' => 'إحصائيات',
    'plural_definite' => 'الإحصائيات',

    /*
    |--------------------------------------------------------------------------
    | Attributes & Placeholders
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'no' => [
            'label' => 'رقم الإحصائية',
            'placeholder' => 'أدخل رقم الإحصائية',
            'confirmation' => [
                'label' => 'تأكيد رقم الإحصائية',
                'placeholder' => 'أدخل رقم الإحصائية',
            ],
        ],
        'name' => [
            'label' => 'الإسم',
            'placeholder' => 'أدخل اسم الإحصائية',
            'confirmation' => [
                'label' => 'تأكيد الإسم',
                'placeholder' => 'أدخل اسم الإحصائية',
            ],
        ],
        'slug' => [
            'label' => 'الاسم اللطيف',
            'placeholder' => 'statistic-example',
            'confirmation' => [
                'label' => 'تأكيد الإسم اللطيف',
                'placeholder' => 'statistic-example',
            ],
        ],
        'active' => [
            'label' => 'مفعّلة ؟',
            'placeholder' => null,
        ],
        'created_at' => [
            'label' => 'تاريخ الإنشاء',
            'placeholder' => null,
        ],
        'updated_at' => [
            'label' => 'آخر تحديث',
            'placeholder' => null,
        ],
        'force' => [
            'label' => 'حذف نهائي ؟',
            'placeholder' => null,
        ],
    ],

    'placeholders' => [
        'slug' => [
            'placeholder' => 'statistic-example',
        ],
    ],
];
