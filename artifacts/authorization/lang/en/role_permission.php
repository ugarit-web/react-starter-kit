<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the role permission is referred to across the UI and the feedback messages.
    */

    'name' => 'Role Permission',
    'singular' => 'Role Permission',
    'plural' => 'Role Permissions',
    'plural_definite' => 'The Role Permissions',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'role_id' => [
            'label' => 'Role',
            'placeholder' => null,
        ],

        'permission_id' => [
            'label' => 'Permission',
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
