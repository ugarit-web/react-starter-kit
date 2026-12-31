<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Artifact Domain Metadata
    |--------------------------------------------------------------------------
    | How the artifact is presented in the panel: its sidebar entry and its summary page.
    */

    'name' => 'السجل المركزي',
    'description' => 'السجل المركزي والبنية التحتية المرجعية لتوثيق المصنوعات والنماذج وخرائط التحويل والثوابت البرمجية',

    /*
    |--------------------------------------------------------------------------
    | Artifact Model Naming
    |--------------------------------------------------------------------------
    */

    'singular' => 'مصنوعة برمجية',
    'plural' => 'مصنوعات برمجية',
    'plural_definite' => 'المصنوعات البرمجية',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'slug' => [
            'label' => 'المعرّف النصي (Slug)',
            'placeholder' => null,
        ],

        'artifact_type' => [
            'label' => 'نوع المصنوعة',
            'placeholder' => null,
        ],

        'version' => [
            'label' => 'الإصدار',
            'placeholder' => null,
        ],

        'is_enabled' => [
            'label' => 'مفعّلة',
            'placeholder' => null,
        ],

        'name' => [
            'label' => 'الاسم',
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
