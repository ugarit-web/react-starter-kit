<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The listing criteria of IndexBranchesCapability: search, sort, page, and its filters.
 *
 *     ?search=dam&sort=-name&page=2&per_page=20&active=1
 */
class IndexBranchParcel extends QueryParcel
{
    /**
     * @param  bool|null  $active  Only enabled (true) or disabled (false) branches.
     */
    public function __construct(
        public ?bool $active = null,
    ) {}

    /**
     * The columns the search term is matched against; name is translated.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['slug', 'name'];
    }

    /**
     * The columns a listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['slug', 'name', 'created_at'];
    }
}
