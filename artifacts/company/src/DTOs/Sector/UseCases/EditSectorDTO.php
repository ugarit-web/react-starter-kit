<?php

namespace Ugarit\Artifacts\Company\DTOs\Sector\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing the input boundary for the Edit Sector use case.
 *
 * Intended to carry validated data required to modify an existing sector.
 * Properties can be introduced as editable fields become defined.
 */
class EditSectorDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * Editable attributes should be added explicitly through the constructor
     * to maintain strong typing and controlled data flow.
     */
    public function __construct() {}
}
