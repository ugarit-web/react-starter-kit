<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Branch;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\ResourceCollection;

/**
 * JSON resource collection representing Branches.
 *
 * Transforms branch models into API-ready structures
 * and attaches lightweight metadata to the response.
 */
class BranchCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array representation.
     *
     * Each item is resolved through BranchResource
     * to ensure consistent output formatting.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->collection->map(
            fn ($branch) => (new BranchResource($branch))->resolve()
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
