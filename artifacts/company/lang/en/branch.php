<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    */

    'name' => 'Branch',
    'singular' => 'Branch',
    'plural' => 'Branches',
    'plural_definite' => 'The Branches',

    /*
    |--------------------------------------------------------------------------
    | Attributes & Placeholders
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => [
            'label' => 'Name',
            'placeholder' => 'Enter branch name',
            'confirmation' => [
                'label' => 'Confirm Name',
                'placeholder' => 'Enter branch name',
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
