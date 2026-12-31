<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming (Entity Mugaritdata)
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    | These values help standardize how the entity is referenced in Arabic.
    */

    'name' => 'قسم',
    'singular' => 'قسم',
    'plural' => 'أقسام',

    // If you want a definite plural form (e.g. "الأقسام"), keep it as a token too.
    // You can later decide to pass a different value if your grammar needs it.
    'plural_definite' => 'الأقسام',

    /*
    |--------------------------------------------------------------------------
    | Attributes (UI Mugaritdata for Model Fields)
    |--------------------------------------------------------------------------
    | Defines how each attribute should appear in forms, confirmations,
    | and UI components such as labels and placeholders.
    */

    'attributes' => [

        'name' => [
            // Display name for the entity name field.
            'label' => 'الإسم',

            // Input hint shown in forms.
            'placeholder' => 'أدخل اسم القسم',

            // Confirmation field mugaritdata used in validation UIs.
            'confirmation' => [
                'label' => 'تأكيد الإسم',
                'placeholder' => 'أدخل اسم القسم',
            ],
        ],

        'slug' => [
            // URL-friendly identifier shown in admin forms.
            'label' => 'الاسم اللطيف',

            // Example format to guide the user.
            'placeholder' => 'department-example',

            // Confirmation mugaritdata for slug input.
            'confirmation' => [
                'label' => 'تأكيد الإسم اللطيف',
                'placeholder' => 'department-example',
            ],
        ],

        'branch_id' => [
            // The branch the department belongs to.
            'label' => 'الفرع',
            'placeholder' => 'اختر الفرع',
        ],

        'active' => [
            // Indicates whether the entity is enabled.
            'label' => 'مفعّلة ؟',
            'placeholder' => null,
        ],

        'created_at' => [
            // Creation timestamp label used in tables or dugaritils view.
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
