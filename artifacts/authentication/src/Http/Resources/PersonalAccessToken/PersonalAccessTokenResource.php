<?php

namespace Ugarit\Artifacts\Authentication\Http\Resources\PersonalAccessToken;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a PersonalAccessToken.
 */
class PersonalAccessTokenResource extends JsonResource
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
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tokenable_type' => $this->tokenable_type,
            'tokenable_id' => $this->tokenable_id,
            'tokenable_label' => \Ugarit\Artifacts\Identity\Support\PolymorphicLabelResolver::resolve($this->relationLoaded('tokenable') ? $this->tokenable : null, $this->tokenable_type, $this->tokenable_id),
            'name' => $this->name,
            'token' => $this->token,
            'abilities' => $this->abilities,
            'last_used_at' => $this->last_used_at,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
