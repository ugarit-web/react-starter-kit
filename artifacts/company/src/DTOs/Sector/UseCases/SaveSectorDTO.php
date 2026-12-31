<?php

namespace Ugarit\Artifacts\Company\DTOs\Sector\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO used as the input boundary for saving a Sector.
 *
 * Supports both create and update operations depending on
 * whether an ID is provided.
 */
class SaveSectorDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing sector ID (null when creating).
     * @param string $slug URL-friendly unique identifier.
     * @param bool $active Indicates whether the sector is enabled.
     */
    public function __construct(
        public ?int $id = null,
        public string $slug,
        public bool $active,
    ) {}
}
