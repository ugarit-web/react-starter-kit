<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the password is referred to across the UI and the feedback messages.
    */

    'name' => 'كلمة مرور',
    'singular' => 'كلمة مرور',
    'plural' => 'كلمات مرور',
    'plural_definite' => 'كلمات المرور',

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
        'hash' => [
            'label' => 'التجزئة المشفرة',
            'placeholder' => null,
        ],
        'algorithm' => [
            'label' => 'الخوارزمية',
            'placeholder' => null,
        ],
        'is_current' => [
            'label' => 'كلمة المرور الحالية',
            'placeholder' => null,
        ],
        'status' => [
            'label' => 'الحالة',
            'placeholder' => null,
        ],
        'failed_attempts' => [
            'label' => 'المحاولات الفاشلة',
            'placeholder' => null,
        ],
        'locked_until' => [
            'label' => 'مقفل حتى',
            'placeholder' => null,
        ],
        'password_changed_at' => [
            'label' => 'تاريخ تغيير كلمة المرور',
            'placeholder' => null,
        ],
        'expires_at' => [
            'label' => 'تاريخ الانتهاء',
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
