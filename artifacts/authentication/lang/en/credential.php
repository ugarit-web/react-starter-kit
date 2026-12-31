<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the credential is referred to across the UI and the feedback messages.
    */

    'name' => 'Credential',
    'singular' => 'Credential',
    'plural' => 'Credentials',
    'plural_definite' => 'The Credentials',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'user_id' => [
            'label' => 'User',
            'placeholder' => null,
        ],

        'credential_type_id' => [
            'label' => 'Credential Type',
            'placeholder' => null,
        ],

        'identifier' => [
            'label' => 'Identifier',
            'placeholder' => null,
        ],

        'secret' => [
            'label' => 'Secret',
            'placeholder' => null,
        ],

        'is_active' => [
            'label' => 'Is Active',
            'placeholder' => null,
        ],

        'expires_at' => [
            'label' => 'Expires At',
            'placeholder' => null,
        ],

        'last_used_at' => [
            'label' => 'Last Used At',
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
