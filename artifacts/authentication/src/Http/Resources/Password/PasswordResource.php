<?php

namespace Ugarit\Artifacts\Authentication\Http\Resources\Password;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a Password.
 */
class PasswordResource extends JsonResource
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
            'hash' => $this->hash,
            'algorithm' => $this->algorithm,
            'is_current' => $this->is_current,
            'status' => $this->status,
            'failed_attempts' => $this->failed_attempts,
            'locked_until' => $this->locked_until,
            'expires_at' => $this->expires_at,
            'password_changed_at' => $this->password_changed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
