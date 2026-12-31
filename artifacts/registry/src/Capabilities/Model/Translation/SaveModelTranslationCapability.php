<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Model\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Model\ModelTranslationRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Model\Capabilities\Translation\SaveModelTranslationResult;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Outcomes\Model\ModelOutcome;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation\SaveModelTranslationParcel;

/**
 * Creates or updates the translation of a Model for one locale.
 *
 * A parcel without an attached model is addressed by model_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Model::class)]
class SaveModelTranslationCapability extends Capability
{
    /**
     * @param  ModelTranslationRepositoryInterface  $translations  Model translation data access.
     */
    public function __construct(protected ModelTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveModelTranslationParcel  $data  The translated values, addressed by attached model or model_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveModelTranslationParcel $data): Outcome
    {
        return ModelOutcome::fromResult(SaveModelTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return ModelOutcome::fromResult(SaveModelTranslationResult::FAILED);
    }
}
