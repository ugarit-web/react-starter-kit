<?php

namespace Ugarit\Artifacts\Company\Responses\Sector\UseCases\Translation;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\I18n\Helpers\LocaleHelper;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\Translation\DestroySectorTranslationResult;
use Ugarit\Artifacts\Company\Responses\Sector\SectorResponse;

/**
 * Response wrapper for the DestroySectorTranslation use case.
 *
 * Extends the base Sector response with translation-specific
 * context such as the localized name and language.
 */
readonly class DestroySectorTranslationResponse extends SectorResponse
{
    /**
     * Create a new response instance.
     *
     * @param DestroySectorTranslationResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|null $data Optional payload.
     */
    public function __construct(
        DestroySectorTranslationResult $result,
        JsonResource|ResourceCollection|null $data = null
    ) {
        // Resolve locale metadata for contextual messaging.
        $locale = LocaleHelper::getLocaleById($data?->resource?->locale_id);

        $context = [
            'entity' => $data?->resource?->name,
            'locale' => $locale?->language?->name,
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
