<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the entity is referred to across the UI and the feedback messages.
    */

    'name' => 'Entity',
    'singular' => 'Entity',
    'plural' => 'Entities',
    'plural_definite' => 'The Entities',

    /*
    |--------------------------------------------------------------------------
    | Attributes
    |--------------------------------------------------------------------------
    | The label and placeholder of each field in forms, tables and validation messages.
    */

    'attributes' => [
        'entity_type_id' => [
            'label' => 'Entity Type',
            'placeholder' => null,
        ],

        'status' => [
            'label' => 'Status',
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
