<?php

namespace Ugarit\Artifacts\Company\Responses\Sector\UseCases;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\DestroySectorResult;
use Ugarit\Artifacts\Company\Responses\Sector\SectorResponse;

/**
 * Response wrapper for the DestroySector use case.
 *
 * Provides a typed result and optional payload while extending
 * the shared Sector response context.
 */
readonly class DestroySectorResponse extends SectorResponse
{
    /**
     * Create a new response instance.
     *
     * @param DestroySectorResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|null $data Optional payload.
     */
    public function __construct(
        DestroySectorResult $result,
        JsonResource|ResourceCollection|null $data
    ) {
        parent::__construct($result, $data);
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
