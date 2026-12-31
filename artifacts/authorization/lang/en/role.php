<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the role is referred to across the UI and the feedback messages.
    */

    'name' => 'Role',
    'singular' => 'Role',
    'plural' => 'Roles',
    'plural_definite' => 'The Roles',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'name' => [
            'label' => 'Name',
            'placeholder' => null,
        ],

        'slug' => [
            'label' => 'Slug',
            'placeholder' => null,
        ],

        'scope' => [
            'label' => 'Scope',
            'placeholder' => null,
        ],

        'is_system' => [
            'label' => 'Is System',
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
