<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Model\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The context of the Model creation form.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class CreateModelParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     */
    public function __construct(
    ) {}
}
