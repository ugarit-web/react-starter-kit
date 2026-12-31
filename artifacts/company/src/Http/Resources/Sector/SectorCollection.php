<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Sector;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\ResourceCollection;

/**
 * JSON resource collection representing Sectors.
 *
 * Transforms sector models into API-ready structures
 * and attaches lightweight metadata to the response.
 */
class SectorCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array representation.
     *
     * Each item is resolved through SectorResource
     * to ensure consistent output formatting.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->collection->map(
            fn ($sector) => (new SectorResource($sector))->resolve()
        )->all();
    }

    /**
     * Attach additional metadata to the response.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'total'     => $this->collection->count(),
                'timestamp' => now(),
            ],
        ];
    }
}
