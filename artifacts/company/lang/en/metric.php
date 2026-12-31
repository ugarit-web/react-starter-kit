<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Entity Identity & Naming
    |--------------------------------------------------------------------------
    | Human-readable names used across UI, messages, and generated text.
    | These values help standardize how the entity is referenced in English.
    */

    'name' => 'Metric',
    'singular' => 'Metric',
    'plural' => 'Metrics',
    'plural_definite' => 'The Metrics',

    /*
    |--------------------------------------------------------------------------
    | Attributes (UI Metadata for Model Fields)
    |--------------------------------------------------------------------------
    | Defines how each attribute should appear in forms, confirmations,
    | and UI components such as labels and placeholders.
    */

    'attributes' => [

        'statistic_id' => [
            // Foreign key reference to the parent statistic record.
            'label' => 'Statistic',
            'placeholder' => 'Select statistic',
        ],

        'name' => [
            // Display name for the metric.
            'label' => 'Name',

            // Input hint shown in forms.
            'placeholder' => 'Enter metric name',

            // Confirmation field metadata used in validation UIs.
            'confirmation' => [
                'label' => 'Confirm Name',
                'placeholder' => 'Enter metric name',
            ],
        ],

        'active' => [
            // Indicates whether the metric is enabled.
            'label' => 'Active?',
            'placeholder' => null,
        ],

        'created_at' => [
            // Creation timestamp label used in tables or details view.
            'label' => 'Created At',
            'placeholder' => null,
        ],

        'updated_at' => [
            // Last update timestamp label.
            'label' => 'Updated At',
            'placeholder' => null,
        ],

        'force' => [
            // Used when confirming permanent deletion actions.
            'label' => 'Force Delete?',
            'placeholder' => null,
        ],
    ],
];
