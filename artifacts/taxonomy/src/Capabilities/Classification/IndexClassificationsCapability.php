<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Classification;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Classification\ClassificationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Classification\Capabilities\IndexClassificationsResult;
use Ugarit\Artifacts\Taxonomy\Models\Classification;
use Ugarit\Artifacts\Taxonomy\Outcomes\Classification\ClassificationOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\IndexClassificationParcel;

/**
 * Lists the Classification records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Classification::class)]
class IndexClassificationsCapability extends Capability
{
    /**
     * @param  ClassificationRepositoryInterface  $classifications  Data access for this capability.
     */
    public function __construct(protected ClassificationRepositoryInterface $classifications)
    {
        // Resolved by the container and promoted to $this->classifications.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  IndexClassificationParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexClassificationParcel $data = null): Outcome
    {
        return ClassificationOutcome::fromResult(IndexClassificationsResult::SUCCESS, $this->classifications->browse($data ?? new IndexClassificationParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ClassificationOutcome::fromResult(IndexClassificationsResult::FAILED);
    }
}
