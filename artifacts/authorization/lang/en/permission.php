<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the permission is referred to across the UI and the feedback messages.
    */

    'name' => 'Permission',
    'singular' => 'Permission',
    'plural' => 'Permissions',
    'plural_definite' => 'The Permissions',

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

        'artifact' => [
            'label' => 'Artifact',
            'placeholder' => null,
        ],

        'resource' => [
            'label' => 'Resource',
            'placeholder' => null,
        ],

        'action' => [
            'label' => 'Action',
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
