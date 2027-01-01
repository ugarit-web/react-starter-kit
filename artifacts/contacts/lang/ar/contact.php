<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the contact is referred to across the UI and the feedback messages.
    */

    'name' => 'جهة اتصال',
    'singular' => 'جهة اتصال',
    'plural' => 'جهات اتصال',
    'plural_definite' => 'جهات الاتصال',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'entity_id' => [
            'label' => 'الكيان',
            'placeholder' => null,
        ],

        'contact_type_id' => [
            'label' => 'نوع الاتصال',
            'placeholder' => null,
        ],

        'contact_value' => [
            'label' => 'بيانات الاتصال',
            'placeholder' => null,
        ],

        'is_primary' => [
            'label' => 'رئيسي؟',
            'placeholder' => null,
        ],

        'is_verified' => [
            'label' => 'موثق؟',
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

