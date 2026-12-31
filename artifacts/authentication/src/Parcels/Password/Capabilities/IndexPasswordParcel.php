<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Password listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexPasswordParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $user_id  Only the records with this user_id.
     * @param  bool|null  $is_current  Only the records with this is_current.
     */
    public function __construct(
        public ?int $user_id = null,
        public ?bool $is_current = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['hash', 'algorithm', 'status', 'locked_until', 'expires_at', 'password_changed_at'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['hash', 'algorithm', 'status', 'locked_until', 'expires_at', 'password_changed_at', 'created_at'];
    }
}
