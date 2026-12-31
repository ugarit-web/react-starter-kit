<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Model\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Model\ModelTranslationRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Model\Capabilities\Translation\DestroyModelTranslationResult;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Outcomes\Model\ModelOutcome;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation\DestroyModelTranslationParcel;

/**
 * Deletes the translation of a Model: an attached translation model, or the
 * translation of model_id + locale code.
 */
#[Authorize('translate', Model::class)]
class DestroyModelTranslationCapability extends Capability
{
    /**
     * @param  ModelTranslationRepositoryInterface  $translations  Model translation data access.
     */
    public function __construct(protected ModelTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyModelTranslationParcel  $data  The attached translation model, or model_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyModelTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->model_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by model_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->model_id, $data->locale);

        return ModelOutcome::fromResult(DestroyModelTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return ModelOutcome::fromResult(DestroyModelTranslationResult::FAILED);
    }
}
