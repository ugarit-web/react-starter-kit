<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the actor is referred to across the UI and the feedback messages.
    */

    'name' => 'Actor',
    'singular' => 'Actor',
    'plural' => 'Actors',
    'plural_definite' => 'The Actors',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'entity_id' => [
            'label' => 'Entity',
            'placeholder' => null,
        ],

        'context_id' => [
            'label' => 'Context',
            'placeholder' => null,
        ],

        'actor_type_id' => [
            'label' => 'Actor Type',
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

        'bio' => [
            'label' => 'Bio',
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
