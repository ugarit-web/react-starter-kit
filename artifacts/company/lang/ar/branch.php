<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    */

    'name' => 'فرع',
    'singular' => 'فرع',
    'plural' => 'أفرع',
    'plural_definite' => 'الأفرع',

    /*
    |--------------------------------------------------------------------------
    | Attributes & Placeholders
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => [
            'label' => 'الإسم',
            'placeholder' => 'أدخل اسم الفرع',
            'confirmation' => [
                'label' => 'تأكيد الإسم',
                'placeholder' => 'أدخل اسم الفرع',
            ],
        ],
        'slug' => [
            'label' => 'الاسم اللطيف',
            'placeholder' => 'branch-example',
            'confirmation' => [
                'label' => 'تأكيد الإسم اللطيف',
                'placeholder' => 'branch-example',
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
            'placeholder' => 'branch-example',
        ],
    ],
];
