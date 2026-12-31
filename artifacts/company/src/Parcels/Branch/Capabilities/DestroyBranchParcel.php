<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * Parcel representing the input data boundary for the Destroy Branch capability.
 */
class DestroyBranchParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param int|null $id The Branch model identifier to be deleted.
     * @param string|null $slug_confirmation Confirmation slug matching the model.
     * @param bool $force Indicates whether to permanently force delete.
     */
    public function __construct(
        public ?int $id = null,
        public ?string $slug_confirmation = null,
        public bool $force = false,
    ) {}
}
