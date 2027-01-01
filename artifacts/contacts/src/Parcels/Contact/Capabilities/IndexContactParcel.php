<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Contact listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexContactParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $entity_id  Only the records with this entity_id.
     * @param  int|null  $contact_type_id  Only the records with this contact_type_id.
     * @param  bool|null  $is_primary  Only the records with this is_primary.
     * @param  bool|null  $is_verified  Only the records with this is_verified.
     */
    public function __construct(
        public ?int $entity_id = null,
        public ?int $contact_type_id = null,
        public ?bool $is_primary = null,
        public ?bool $is_verified = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['contact_value'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['contact_value', 'created_at'];
    }
}
