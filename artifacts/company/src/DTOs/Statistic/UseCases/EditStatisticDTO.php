<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing the input boundary for the Edit Statistic use case.
 *
 * Intended to carry validated data required to modify an existing statistic.
 * Properties can be introduced as editable fields become defined.
 */
class EditStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * Editable attributes should be added explicitly through the constructor
     * to maintain strong typing and controlled data flow.
     */
    public function __construct() {}
}
