<?php

namespace Ugarit\Artifacts\Company\Responses\Sector\UseCases;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\ShowSectorResult;
use Ugarit\Artifacts\Company\Responses\Sector\SectorResponse;

/**
 * Response wrapper for the ShowSector use case.
 *
 * Extends the base Sector response context and injects
 * entity-specific context (e.g., sector name) when available.
 */
readonly class ShowSectorResponse extends SectorResponse
{
    /**
     * Create a new response instance.
     *
     * @param ShowSectorResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|null $data Optional payload.
     */
    public function __construct(
        ShowSectorResult $result,
        JsonResource|ResourceCollection|null $data
    ) {
        // Operation-specific context (used in localized messages).
        $context = [
            'entity' => $data?->resource?->name,
        ];

        parent::__construct($result, $data, $context);
    }

    /**
     * Map results to follow-up UI actions.
     *
     * @return array<int, Action>
     */
    protected function actionMap(): array
    {
        return match ($this->result) {
            default => [],
        };
    }
}
