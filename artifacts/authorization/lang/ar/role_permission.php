<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the role permission is referred to across the UI and the feedback messages.
    */

    'name' => 'صلاحية دور',
    'singular' => 'صلاحية دور',
    'plural' => 'صلاحيات أدوار',
    'plural_definite' => 'صلاحيات الأدوار',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'role_id' => [
            'label' => 'الدور',
            'placeholder' => null,
        ],
        'permission_id' => [
            'label' => 'الصلاحية',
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

