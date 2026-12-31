<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the personal access token is referred to across the UI and the feedback messages.
    */

    'name' => 'رمز وصول شخصي',
    'singular' => 'رمز وصول شخصي',
    'plural' => 'رموز وصول شخصية',
    'plural_definite' => 'رموز الوصول الشخصية',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'tokenable_type' => [
            'label' => 'نوع الكيان المالك',
            'placeholder' => null,
        ],
        'tokenable_id' => [
            'label' => 'المالك',
            'placeholder' => null,
        ],
        'name' => [
            'label' => 'الاسم',
            'placeholder' => null,
        ],
        'token' => [
            'label' => 'الرمز',
            'placeholder' => null,
        ],
        'abilities' => [
            'label' => 'الصلاحيات',
            'placeholder' => null,
        ],
        'last_used_at' => [
            'label' => 'آخر استخدام',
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

