<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Entity listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexEntityParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $entity_type_id  Only the records with this entity_type_id.
     */
    public function __construct(
        public ?int $entity_type_id = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['status'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['status', 'created_at'];
    }
}
