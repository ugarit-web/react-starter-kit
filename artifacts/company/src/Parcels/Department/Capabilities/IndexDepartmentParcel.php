<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Parcels\Department\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the departments listing, read from the query string with fromQuery().
 */
class IndexDepartmentParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $branch_id  Only the departments of this branch.
     * @param  bool|null  $active  Only enabled (true) or disabled (false) departments.
     */
    public function __construct(
        public ?int $branch_id = null,
        public ?bool $active = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['slug', 'name'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['slug', 'name', 'created_at'];
    }
}
