<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the RolePermission listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexRolePermissionParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $role_id  Only the records with this role_id.
     * @param  int|null  $permission_id  Only the records with this permission_id.
     */
    public function __construct(
        public ?int $role_id = null,
        public ?int $permission_id = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return [];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['created_at'];
    }
}
