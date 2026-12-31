<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    */

    'name' => 'Sector',
    'singular' => 'Sector',
    'plural' => 'Sectors',
    'plural_definite' => 'The Sectors',

    /*
    |--------------------------------------------------------------------------
    | Attributes & Placeholders
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => [
            'label' => 'Name',
            'placeholder' => 'Enter sector name',
            'confirmation' => [
                'label' => 'Confirm Name',
                'placeholder' => 'Enter sector name',
            ],
        ],
        'slug' => [
            'label' => 'Slug',
            'placeholder' => 'north-of-gaza',
            'confirmation' => [
                'label' => 'Confirm Slug',
                'placeholder' => 'north-of-gaza',
            ],
        ],
        'active' => [
            'label' => 'Active?',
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
            'label' => 'Force Delete?',
            'placeholder' => null,
        ],
    ],

    'placeholders' => [
        'slug' => [
            'placeholder' => 'north-of-gaza',
        ],
    ],
];
