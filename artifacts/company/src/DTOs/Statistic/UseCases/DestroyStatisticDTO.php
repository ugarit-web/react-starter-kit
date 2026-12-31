<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO used as the input boundary for deleting a Statistic.
 *
 * Carries confirmation data and deletion strategy flags
 * required to safely execute the destroy use case.
 */
class DestroyStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param string $slug_confirmation Value used to confirm the deletion request.
     * @param bool $force When true, permanently deletes the record instead of soft-deleting.
     */
    public function __construct(
        public string $slug_confirmation,
        public bool $force,
    ) {}
}
