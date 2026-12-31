<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the group is referred to across the UI and the feedback messages.
    */

    'name' => 'المجموعة',
    'singular' => 'مجموعة',
    'plural' => 'مجموعات',
    'plural_definite' => 'المجموعات',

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
