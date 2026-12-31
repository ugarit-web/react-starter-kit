<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Parcels\Department\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The department to delete: an attached model or its id, and whether to force-delete it.
 */
class DestroyDepartmentParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The Department model identifier.
     * @param  string|null  $slug_confirmation  Confirmation slug matching the model.
     * @param  bool  $force  Whether to permanently delete it.
     */
    public function __construct(
        public ?int $id = null,
        public ?string $slug_confirmation = null,
        public bool $force = false,
    ) {}
}
