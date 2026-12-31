<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * Parcel representing the input data boundary for the Show Branch capability.
 */
class ShowBranchParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param int $id The Branch model identifier.
     */
    public function __construct(
        public int $id,
    ) {}
}
