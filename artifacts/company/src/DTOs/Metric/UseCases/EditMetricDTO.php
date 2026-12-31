<?php

namespace Ugarit\Artifacts\Company\DTOs\Metric\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing the input boundary for the Edit Metric use case.
 *
 * Intended to carry validated data required to modify an existing metric.
 * Properties can be introduced as editable fields become defined.
 */
class EditMetricDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * Editable attributes should be added explicitly through the constructor
     * to maintain strong typing and controlled data flow.
     */
    public function __construct() {}
}
