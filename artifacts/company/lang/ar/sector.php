<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    */

    'name' => 'مجال',
    'singular' => 'مجال',
    'plural' => 'مجالات',
    'plural_definite' => 'المجالات',

    /*
    |--------------------------------------------------------------------------
    | Attributes & Placeholders
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => [
            'label' => 'الإسم',
            'placeholder' => 'أدخل اسم المجال',
            'confirmation' => [
                'label' => 'تأكيد الإسم',
                'placeholder' => 'أدخل اسم المجال',
            ],
        ],
        'slug' => [
            'label' => 'الاسم اللطيف',
            'placeholder' => 'sector-example',
            'confirmation' => [
                'label' => 'تأكيد الإسم اللطيف',
                'placeholder' => 'sector-example',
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
            'placeholder' => 'sector-example',
        ],
    ],
];
