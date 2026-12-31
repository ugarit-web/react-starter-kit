<?php

namespace Ugarit\Artifacts\Company\Responses\Sector\Services;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Support\Collection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Sector\Services\SaveSectorResult;
use Ugarit\Artifacts\Company\Responses\Sector\SectorResponse;

/**
 * Response wrapper for the SaveSector service operation.
 *
 * Enriches the base Sector response context and defines
 * result-driven UI actions (e.g., redirect to the show page on success).
 */
readonly class SaveSectorResponse extends SectorResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveSectorResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|Collection|null $data Response payload.
     */
    public function __construct(
        SaveSectorResult $result,
        JsonResource|ResourceCollection|Collection|null $data,
    ) {
        // Build operation-specific context locally (do not persist as a property).
        $context = [
            'entity' => $data?->resource?->slug,
        ];

        parent::__construct($result, $data, $context);
    }

    /**
     * Map results to follow-up actions returned to the presentation layer.
     *
     * @return array<int, Action>
     */
    protected function actionMap(): array
    {
        return match ($this->result) {
            SaveSectorResult::SUCCESS => [
                Action::redirect(
                    route('sector.show', $this->data?->resource->id),
                    __('actions.view')
                ),
            ],
            default => [],
        };
    }
}
