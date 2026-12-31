<?php

namespace Ugarit\Artifacts\Authentication\Http\Resources\Credential;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a Credential.
 */
class CredentialResource extends JsonResource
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
            'user_id' => $this->user_id,
            'credential_type_id' => $this->credential_type_id,
            'credential_type_label' => $this->whenLoaded('credentialType', fn () => $this->credentialType?->name ?? $this->credentialType?->slug),
            'identifier' => $this->identifier,
            'secret' => $this->secret,
            'is_active' => $this->is_active,
            'expires_at' => $this->expires_at,
            'last_used_at' => $this->last_used_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
