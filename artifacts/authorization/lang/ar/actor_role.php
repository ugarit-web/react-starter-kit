<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the actor role is referred to across the UI and the feedback messages.
    */

    'name' => 'دور فاعل',
    'singular' => 'دور فاعل',
    'plural' => 'أدوار فاعلين',
    'plural_definite' => 'أدوار الفاعلين',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'actor_id' => [
            'label' => 'الفاعل',
            'placeholder' => null,
        ],
        'role_id' => [
            'label' => 'الدور',
            'placeholder' => null,
        ],
        'context_id' => [
            'label' => 'السياق',
            'placeholder' => null,
        ],
        'expires_at' => [
            'label' => 'تاريخ انتهاء الصلاحية',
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
