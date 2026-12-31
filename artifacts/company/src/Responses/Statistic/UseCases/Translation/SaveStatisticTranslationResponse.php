<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\UseCases\Translation;

use Ugarit\Artifacts\Company\Http\Resources\Statistic\Translation\StatisticTranslationCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\Translation\StatisticTranslationResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\I18n\Helpers\LocaleHelper;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\Translation\SaveStatisticTranslationResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the SaveStatisticTranslation use case.
 *
 * Extends the base Statistic response with translation-specific
 * context such as the localized name and language.
 */
readonly class SaveStatisticTranslationResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveStatisticTranslationResult $result Operation outcome.
     * @param StatisticTranslationResource|StatisticTranslationCollection|null $data Response payload.
     */
    public function __construct(
        SaveStatisticTranslationResult $result,
        StatisticTranslationResource|StatisticTranslationCollection|null $data = null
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
