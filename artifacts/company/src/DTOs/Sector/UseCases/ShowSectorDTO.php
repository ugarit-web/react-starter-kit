<?php

namespace Ugarit\Artifacts\Company\DTOs\Sector\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing a single Sector in read operations.
 *
 * Returned by the show use case as a presentation-friendly
 * projection detached from the domain model.
 */
class ShowSectorDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int $id Sector identifier.
     * @param string $slug URL-friendly unique key.
     * @param string $name Display name of the sector.
     * @param bool $active Indicates whether the sector is enabled.
     */
    public function __construct(
        public int $id,
        public string $slug,
        public string $name,
        public bool $active,
    ) {}
}
