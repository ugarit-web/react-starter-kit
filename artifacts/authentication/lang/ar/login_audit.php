<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the login audit is referred to across the UI and the feedback messages.
    */

    'name' => 'سجل دخول',
    'singular' => 'سجل دخول',
    'plural' => 'سجلات دخول',
    'plural_definite' => 'سجلات الدخول',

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
        'identifier' => [
            'label' => 'المعرّف',
            'placeholder' => null,
        ],
        'ip_address' => [
            'label' => 'عنوان IP',
            'placeholder' => null,
        ],
        'user_agent' => [
            'label' => 'متصفح المستخدم',
            'placeholder' => null,
        ],
        'status' => [
            'label' => 'الحالة',
            'placeholder' => null,
        ],
        'failure_reason' => [
            'label' => 'سبب الفشل',
            'placeholder' => null,
        ],
        'succeeded' => [
            'label' => 'ناجح',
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
