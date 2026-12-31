<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Sector\Translation;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a single Sector translation.
 *
 * Converts the translation model into a stable API response
 * independent from internal database structure.
 */
class SectorTranslationResource extends JsonResource
{
    /**
     * Disable the default "data" wrapper for this resource.
     *
     * @var string|null
     */
    public static $wrap = null;

    /**
     * Transform the resource into its API array representation.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'sector_id' => $this->sector_id,
            'locale_id'      => $this->locale_id,
            'locale'         => $this->locale_code,
            'name'           => $this->name,
            'created_at'     => $this->created_at,
            'updated_at'     => $this->updated_at,
        ];
    }
}
