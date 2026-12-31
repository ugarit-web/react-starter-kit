<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the actor permission is referred to across the UI and the feedback messages.
    */

    'name' => 'Actor Permission',
    'singular' => 'Actor Permission',
    'plural' => 'Actor Permissions',
    'plural_definite' => 'The Actor Permissions',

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

        'permission_id' => [
            'label' => 'Permission',
            'placeholder' => null,
        ],

        'context_id' => [
            'label' => 'Context',
            'placeholder' => null,
        ],

        'is_granted' => [
            'label' => 'Is Granted',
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
