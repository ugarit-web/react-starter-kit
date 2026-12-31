<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the ActorRole listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexActorRoleParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $actor_id  Only the records with this actor_id.
     * @param  int|null  $role_id  Only the records with this role_id.
     * @param  int|null  $context_id  Only the records with this context_id.
     */
    public function __construct(
        public ?int $actor_id = null,
        public ?int $role_id = null,
        public ?int $context_id = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['expires_at'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['expires_at', 'created_at'];
    }
}
