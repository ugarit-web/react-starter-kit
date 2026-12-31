<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Parcels\Department\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The department to show: an attached model, or its id.
 */
class ShowDepartmentParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int  $id  The Department model identifier.
     */
    public function __construct(
        public int $id,
    ) {}
}
