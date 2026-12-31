<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the type is referred to across the UI and the feedback messages.
    */

    'name' => 'النوع',
    'singular' => 'نوع',
    'plural' => 'أنواع',
    'plural_definite' => 'الأنواع',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'slug' => [
            'label' => 'المعرّف النصي (Slug)',
            'placeholder' => null,
        ],

        'active' => [
            'label' => 'الحالة',
            'placeholder' => null,
        ],

        'name' => [
            'label' => 'الاسم',
            'placeholder' => null,
        ],

        'description' => [
            'label' => 'الوصف',
            'placeholder' => null,
        ],

        'created_at' => [
            'label' => 'تاريخ الإنشاء',
            'placeholder' => null,
        ],

        'updated_at' => [
            'label' => 'تاريخ التحديث',
            'placeholder' => null,
        ],

        'force' => [
            'label' => 'حذف نهائي',
            'placeholder' => null,
        ],
    ],
];
