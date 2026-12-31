<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Permission listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexPermissionParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     */
    public function __construct(
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['display_name', 'description', 'name', 'artifact', 'resource', 'action'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['display_name', 'description', 'name', 'artifact', 'resource', 'action', 'created_at'];
    }
}
