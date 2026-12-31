<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the model is referred to across the UI and the feedback messages.
    */

    'name' => 'النموذج البرمجي',
    'singular' => 'نموذج برمجي',
    'plural' => 'نماذج برمجية',
    'plural_definite' => 'النماذج البرمجية',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'artifact_id' => [
            'label' => 'المصنوعة البرمجية',
            'placeholder' => null,
        ],

        'name' => [
            'label' => 'اسم الفئة / النموذج',
            'placeholder' => null,
        ],

        'class_path' => [
            'label' => 'المسار البرمجي (Class Path)',
            'placeholder' => null,
        ],

        'is_active' => [
            'label' => 'نشط',
            'placeholder' => null,
        ],

        'display_name' => [
            'label' => 'الاسم الظاهر',
            'placeholder' => null,
        ],

        'description' => [
            'label' => 'الوصف',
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
