<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeTranslationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\Translation\DestroyTypeTranslationResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation\DestroyTypeTranslationParcel;

/**
 * Deletes the translation of a Type: an attached translation model, or the
 * translation of type_id + locale code.
 */
#[Authorize('translate', Type::class)]
class DestroyTypeTranslationCapability extends Capability
{
    /**
     * @param  TypeTranslationRepositoryInterface  $translations  Type translation data access.
     */
    public function __construct(protected TypeTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyTypeTranslationParcel  $data  The attached translation model, or type_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyTypeTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->type_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by type_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->type_id, $data->locale);

        return TypeOutcome::fromResult(DestroyTypeTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return TypeOutcome::fromResult(DestroyTypeTranslationResult::FAILED);
    }
}
