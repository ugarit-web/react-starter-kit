<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Model\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Model listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexModelParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $artifact_id  Only the records with this artifact_id.
     * @param  bool|null  $is_active  Only the records with this is_active.
     */
    public function __construct(
        public ?int $artifact_id = null,
        public ?bool $is_active = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['display_name', 'description', 'name', 'class_path'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['display_name', 'description', 'name', 'class_path', 'created_at'];
    }
}
