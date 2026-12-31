<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Parcels\Department\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * Class SaveDepartmentParcel
 *
 * Structured data envelope for transporting typed payloads.
 *
 * Declare the fields as promoted public properties. Built with fromArray()/fromRequest(),
 * the parcel remembers which keys were provided: toAttributes() returns only those, so a
 * key sent as null clears its column while an omitted key leaves it untouched.
 */
class SaveDepartmentParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  Existing department ID (null when creating).
     * @param  int|null  $branch_id  The branch the department belongs to.
     * @param  string  $slug  URL-friendly unique identifier.
     * @param  string|null  $name  The department's name.
     * @param  bool  $active  Whether the department is enabled.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $branch_id = null,
        public string $slug = '',
        public ?string $name = null,
        public bool $active = true,
    ) {}
}
