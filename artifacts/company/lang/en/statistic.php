<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    */

    'name' => 'Statistic',
    'singular' => 'Statistic',
    'plural' => 'Statistics',
    'plural_definite' => 'The Statistics',

    /*
    |--------------------------------------------------------------------------
    | Attributes & Placeholders
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'no' => [
            'label' => 'Statistic Number',
            'placeholder' => 'Enter statistic number',
            'confirmation' => [
                'label' => 'Confirm Statistic Number',
                'placeholder' => 'Enter statistic number',
            ],
        ],
        'name' => [
            'label' => 'Name',
            'placeholder' => 'Enter statistic name',
            'confirmation' => [
                'label' => 'Confirm Name',
                'placeholder' => 'Enter statistic name',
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
