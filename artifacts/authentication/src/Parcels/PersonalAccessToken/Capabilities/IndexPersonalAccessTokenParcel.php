<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the PersonalAccessToken listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexPersonalAccessTokenParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $tokenable_id  Only the records with this tokenable_id.
     */
    public function __construct(
        public ?int $tokenable_id = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['tokenable_type', 'name', 'token', 'abilities', 'last_used_at', 'expires_at'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['tokenable_type', 'name', 'token', 'abilities', 'last_used_at', 'expires_at', 'created_at'];
    }
}
