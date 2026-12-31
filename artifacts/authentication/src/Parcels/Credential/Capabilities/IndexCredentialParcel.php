<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Credential listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexCredentialParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $user_id  Only the records with this user_id.
     * @param  int|null  $credential_type_id  Only the records with this credential_type_id.
     * @param  bool|null  $is_active  Only the records with this is_active.
     */
    public function __construct(
        public ?int $user_id = null,
        public ?int $credential_type_id = null,
        public ?bool $is_active = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['identifier', 'secret', 'expires_at', 'last_used_at'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['identifier', 'secret', 'expires_at', 'last_used_at', 'created_at'];
    }
}
