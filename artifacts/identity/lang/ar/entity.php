<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the entity is referred to across the UI and the feedback messages.
    */

    'name' => 'كيان',
    'singular' => 'كيان',
    'plural' => 'كيانات',
    'plural_definite' => 'الكيانات',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'entity_type_id' => [
            'label' => 'نوع الكيان',
            'placeholder' => null,
        ],
        'status' => [
            'label' => 'الحالة',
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

