<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Naming
    |--------------------------------------------------------------------------
    | How the contact is referred to across the UI and the feedback messages.
    */

    'name' => 'Contact',
    'singular' => 'Contact',
    'plural' => 'Contacts',
    'plural_definite' => 'The Contacts',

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

        'contact_type_id' => [
            'label' => 'Contact Type',
            'placeholder' => null,
        ],

        'contact_value' => [
            'label' => 'Contact Value',
            'placeholder' => null,
        ],

        'is_primary' => [
            'label' => 'Is Primary',
            'placeholder' => null,
        ],

        'is_verified' => [
            'label' => 'Is Verified',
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
