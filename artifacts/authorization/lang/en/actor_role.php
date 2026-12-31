<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the actor role is referred to across the UI and the feedback messages.
    */

    'name' => 'Actor Role',
    'singular' => 'Actor Role',
    'plural' => 'Actor Roles',
    'plural_definite' => 'The Actor Roles',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'actor_id' => [
            'label' => 'Actor',
            'placeholder' => null,
        ],

        'role_id' => [
            'label' => 'Role',
            'placeholder' => null,
        ],

        'context_id' => [
            'label' => 'Context',
            'placeholder' => null,
        ],

        'expires_at' => [
            'label' => 'Expires At',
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
