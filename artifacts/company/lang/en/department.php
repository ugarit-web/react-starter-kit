<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming (Entity Mugaritdata)
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    | These values help standardize how the entity is referenced in Arabic.
    */

    'name' => 'Department',
    'singular' => 'Department',
    'plural' => 'Departments',
    'plural_definite' => 'The Departments',


    /*
    |--------------------------------------------------------------------------
    | Attributes (UI Mugaritdata for Model Fields)
    |--------------------------------------------------------------------------
    | Defines how each attribute should appear in forms, confirmations,
    | and UI components such as labels and placeholders.
    */

    'attributes' => [

        'name' => [
            // Display name for the department.
            'label' => 'Name',

            // Input hint shown in forms.
            'placeholder' => 'Enter department name',

            // Confirmation field mugaritdata used in validation UIs.
            'confirmation' => [
                'label' => 'Confirm Name',
                'placeholder' => 'Enter department name',
            ],
        ],

        'slug' => [
            // URL-friendly identifier shown in admin forms.
            'label' => 'Slug',

            // Example format to guide the user.
            'placeholder' => 'north-of-gaza',

            // Confirmation mugaritdata for slug input.
            'confirmation' => [
                'label' => 'Confirm Slug',
                'placeholder' => 'north-of-gaza',
            ],
        ],

        'branch_id' => [
            // The branch the department belongs to.
            'label' => 'Branch',
            'placeholder' => 'Choose a branch',
        ],

        'active' => [
            // Indicates whether the department is enabled.
            'label' => 'Active?',
            'placeholder' => null,
        ],

        'created_at' => [
            // Creation timestamp label used in tables or dugaritils view.
            'label' => 'Created At',
            'placeholder' => null,
        ],

        'updated_at' => [
            // Last update timestamp label.
            'label' => 'Updated At',
            'placeholder' => null,
        ],

        'force' => [
            // Used when confirming permanent deletion actions.
            'label' => 'Force Delete?',
            'placeholder' => null,
        ],
    ],
];
