<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the model is referred to across the UI and the feedback messages.
    */

    'name' => 'Model',
    'singular' => 'Model',
    'plural' => 'Models',
    'plural_definite' => 'The Models',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'artifact_id' => [
            'label' => 'Artifact',
            'placeholder' => null,
        ],

        'name' => [
            'label' => 'Name',
            'placeholder' => null,
        ],

        'class_path' => [
            'label' => 'Class Path',
            'placeholder' => null,
        ],

        'is_active' => [
            'label' => 'Is Active',
            'placeholder' => null,
        ],

        'display_name' => [
            'label' => 'Display Name',
            'placeholder' => null,
        ],

        'description' => [
            'label' => 'Description',
            'placeholder' => null,
        ],

        'created_at' => [
            'label' => 'Created At',
            'placeholder' => null,
        ],

        'updated_at' => [
            'label' => 'Updated At',
            'placeholder' => null,
        ],

        'force' => [
            'label' => 'Force',
            'placeholder' => null,
        ],
    ],
];
