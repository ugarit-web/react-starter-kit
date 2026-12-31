<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Role listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexRoleParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  bool|null  $is_system  Only the records with this is_system.
     */
    public function __construct(
        public ?bool $is_system = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['display_name', 'description', 'name', 'slug', 'scope'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['display_name', 'description', 'name', 'slug', 'scope', 'created_at'];
    }
}
