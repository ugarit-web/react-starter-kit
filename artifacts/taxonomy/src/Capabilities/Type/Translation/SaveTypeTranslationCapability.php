<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeTranslationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\Translation\SaveTypeTranslationResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation\SaveTypeTranslationParcel;

/**
 * Creates or updates the translation of a Type for one locale.
 *
 * A parcel without an attached model is addressed by type_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Type::class)]
class SaveTypeTranslationCapability extends Capability
{
    /**
     * @param  TypeTranslationRepositoryInterface  $translations  Type translation data access.
     */
    public function __construct(protected TypeTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveTypeTranslationParcel  $data  The translated values, addressed by attached model or type_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveTypeTranslationParcel $data): Outcome
    {
        return TypeOutcome::fromResult(SaveTypeTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return TypeOutcome::fromResult(SaveTypeTranslationResult::FAILED);
    }
}
