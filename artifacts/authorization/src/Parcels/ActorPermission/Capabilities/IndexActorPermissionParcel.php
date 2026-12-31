<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the ActorPermission listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexActorPermissionParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $actor_id  Only the records with this actor_id.
     * @param  int|null  $permission_id  Only the records with this permission_id.
     * @param  int|null  $context_id  Only the records with this context_id.
     * @param  bool|null  $is_granted  Only the records with this is_granted.
     */
    public function __construct(
        public ?int $actor_id = null,
        public ?int $permission_id = null,
        public ?int $context_id = null,
        public ?bool $is_granted = null,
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
