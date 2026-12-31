<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the LoginAudit listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexLoginAuditParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $user_id  Only the records with this user_id.
     */
    public function __construct(
        public ?int $user_id = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['identifier', 'ip_address', 'user_agent', 'status', 'failure_reason'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['identifier', 'ip_address', 'user_agent', 'status', 'failure_reason', 'created_at'];
    }
}
