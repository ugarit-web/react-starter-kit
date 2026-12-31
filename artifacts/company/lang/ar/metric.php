<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    | These values help standardize how the entity is referenced in Arabic.
    */

    'name' => 'مقياس',
    'singular' => 'مقياس',
    'plural' => 'مقاييس',
    'plural_definite' => 'المقاييس',

    /*
    |--------------------------------------------------------------------------
    | Attributes (UI Metadata for Model Fields)
    |--------------------------------------------------------------------------
    | Defines how each attribute should appear in forms, confirmations,
    | and UI components such as labels and placeholders.
    */

    'attributes' => [

        'statistic_id' => [
            // Foreign key reference to the parent statistic record.
            'label' => 'الإحصائية المرتبطة',
            'placeholder' => 'اختر الإحصائية المرتبطة',
        ],

        'name' => [
            // Display name for the entity name field.
            'label' => 'الإسم',

            // Input hint shown in forms.
            'placeholder' => 'أدخل اسم المقياس',

            // Confirmation field metadata used in validation UIs.
            'confirmation' => [
                'label' => 'تأكيد الإسم',
                'placeholder' => 'أدخل اسم المقياس',
            ],
        ],

        'active' => [
            // Indicates whether the entity is enabled.
            'label' => 'مفعّلة ؟',
            'placeholder' => null,
        ],

        'created_at' => [
            // Creation timestamp label used in tables or details view.
            'label' => 'تاريخ الإنشاء',
            'placeholder' => null,
        ],

        'updated_at' => [
            // Last update timestamp label.
            'label' => 'آخر تحديث',
            'placeholder' => null,
        ],

        'force' => [
            // Used when confirming permanent deletion actions.
            'label' => 'حذف نهائي ؟',
            'placeholder' => null,
        ],
    ],
];
