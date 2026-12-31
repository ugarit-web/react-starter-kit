<?php

namespace Ugarit\Artifacts\Company\Responses\Sector\UseCases;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\SaveSectorResult;
use Ugarit\Artifacts\Company\Responses\Sector\SectorResponse;

/**
 * Response wrapper for the SaveSector use case.
 *
 * Extends the base Sector response context and defines
 * result-driven UI actions (e.g., redirect to the show page on success).
 */
readonly class SaveSectorResponse extends SectorResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveSectorResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|null $data Response payload.
     */
    public function __construct(
        SaveSectorResult $result,
        JsonResource|ResourceCollection|null $data
    ) {
        // Operation-specific context (used in localized messages).
        $context = [
            'entity' => $data?->resource?->slug,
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
