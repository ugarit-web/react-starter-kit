<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Parcels\Parcel;

/**
 * Class FindUserParcel
 *
 * Typed parcel transporting an identity resolution lookup identifier (username or contact value).
 */
class FindUserParcel extends Parcel
{
    /**
     * Initialize the parcel with the lookup identifier.
     *
     * @param string $identifier Username, primary email, or phone contact value.
     */
    public function __construct(
        public string $identifier = '',
    ) {}
}
