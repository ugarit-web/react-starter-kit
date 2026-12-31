<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing the input boundary for the Create Statistic use case.
 *
 * Intended to hold validated data required for creation.
 * Fields can be introduced as the use case evolves.
 */
class CreateStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * Properties should be added explicitly through the constructor
     * to maintain strong typing and predictable data flow.
     */
    public function __construct() {}
}
