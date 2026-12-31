<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the role is referred to across the UI and the feedback messages.
    */

    'name' => 'دور',
    'singular' => 'دور',
    'plural' => 'أدوار',
    'plural_definite' => 'الأدوار',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'name' => [
            'label' => 'الاسم',
            'placeholder' => null,
        ],
        'slug' => [
            'label' => 'المعرّف النصي',
            'placeholder' => null,
        ],
        'scope' => [
            'label' => 'النطاق',
            'placeholder' => null,
        ],
        'is_system' => [
            'label' => 'دور نظام أساسي',
            'placeholder' => null,
        ],
        'display_name' => [
            'label' => 'الاسم المعروض',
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
