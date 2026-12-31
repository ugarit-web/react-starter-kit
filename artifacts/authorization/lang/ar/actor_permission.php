<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the actor permission is referred to across the UI and the feedback messages.
    */

    'name' => 'صلاحية فاعل',
    'singular' => 'صلاحية فاعل',
    'plural' => 'صلاحيات فاعلين',
    'plural_definite' => 'صلاحيات الفاعلين',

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
        'permission_id' => [
            'label' => 'الصلاحية',
            'placeholder' => null,
        ],
        'context_id' => [
            'label' => 'السياق',
            'placeholder' => null,
        ],
        'is_granted' => [
            'label' => 'ممنوحة',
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
