<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the login audit is referred to across the UI and the feedback messages.
    */

    'name' => 'Login Audit',
    'singular' => 'Login Audit',
    'plural' => 'Login Audits',
    'plural_definite' => 'The Login Audits',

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

        'identifier' => [
            'label' => 'Identifier',
            'placeholder' => null,
        ],

        'ip_address' => [
            'label' => 'Ip Address',
            'placeholder' => null,
        ],

        'user_agent' => [
            'label' => 'User Agent',
            'placeholder' => null,
        ],

        'status' => [
            'label' => 'Status',
            'placeholder' => null,
        ],

        'failure_reason' => [
            'label' => 'Failure Reason',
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
