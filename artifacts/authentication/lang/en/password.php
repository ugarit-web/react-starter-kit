<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the password is referred to across the UI and the feedback messages.
    */

    'name' => 'Password',
    'singular' => 'Password',
    'plural' => 'Passwords',
    'plural_definite' => 'The Passwords',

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

        'hash' => [
            'label' => 'Hash',
            'placeholder' => null,
        ],

        'algorithm' => [
            'label' => 'Algorithm',
            'placeholder' => null,
        ],

        'is_current' => [
            'label' => 'Is Current',
            'placeholder' => null,
        ],

        'status' => [
            'label' => 'Status',
            'placeholder' => null,
        ],

        'failed_attempts' => [
            'label' => 'Failed Attempts',
            'placeholder' => null,
        ],

        'locked_until' => [
            'label' => 'Locked Until',
            'placeholder' => null,
        ],

        'expires_at' => [
            'label' => 'Expires At',
            'placeholder' => null,
        ],

        'password_changed_at' => [
            'label' => 'Password Changed At',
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
