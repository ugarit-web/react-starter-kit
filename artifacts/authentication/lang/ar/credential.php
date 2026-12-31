<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the credential is referred to across the UI and the feedback messages.
    */

    'name' => 'بيان اعتماد',
    'singular' => 'بيان اعتماد',
    'plural' => 'بيانات اعتماد',
    'plural_definite' => 'بيانات الاعتماد',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'user_id' => [
            'label' => 'المستخدم',
            'placeholder' => null,
        ],
        'credential_type_id' => [
            'label' => 'نوع الاعتماد',
            'placeholder' => null,
        ],
        'identifier' => [
            'label' => 'المعرّف',
            'placeholder' => null,
        ],
        'secret' => [
            'label' => 'المفتاح السري',
            'placeholder' => null,
        ],
        'is_active' => [
            'label' => 'نشط',
            'placeholder' => null,
        ],
        'expires_at' => [
            'label' => 'تاريخ الانتهاء',
            'placeholder' => null,
        ],
        'last_used_at' => [
            'label' => 'آخر استخدام',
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
