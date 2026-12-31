<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Actor listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexActorParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $entity_id  Only the records with this entity_id.
     * @param  int|null  $context_id  Only the records with this context_id.
     * @param  int|null  $actor_type_id  Only the records with this actor_type_id.
     * @param  bool|null  $is_active  Only the records with this is_active.
     */
    public function __construct(
        public ?int $entity_id = null,
        public ?int $context_id = null,
        public ?int $actor_type_id = null,
        public ?bool $is_active = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['display_name', 'bio'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['display_name', 'bio', 'created_at'];
    }
}
