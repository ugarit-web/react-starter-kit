<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels;

use Heritage\Parcels\Parcel;

/**
 * Structured data envelope for transporting typed payloads.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class LogoutParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     */
    public function __construct(
        // public ?int $id = null,
    ) {}
}
