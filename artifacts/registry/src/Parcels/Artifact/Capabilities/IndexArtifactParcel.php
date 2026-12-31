<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Artifact listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexArtifactParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  bool|null  $is_enabled  Only the records with this is_enabled.
     */
    public function __construct(
        public ?bool $is_enabled = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['name', 'description', 'slug', 'artifact_type', 'version'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['name', 'description', 'slug', 'artifact_type', 'version', 'created_at'];
    }
}
