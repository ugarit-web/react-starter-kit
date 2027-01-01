<?php

namespace Ugarit\Artifacts\Contacts\Http\Resources\Contact;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a Contact.
 */
class ContactResource extends JsonResource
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
            'entity_id' => $this->entity_id,
            'entity_label' => \Ugarit\Artifacts\Identity\Support\EntityLabelResolver::resolve(
                $this->relationLoaded('entity') ? $this->entity : null,
                $this->entity_id,
            ),
            'contact_type_id' => $this->contact_type_id,
            'contact_type_label' => $this->whenLoaded('contactType', fn () => $this->contactType?->name ?? $this->contactType?->slug),
            'contact_value' => $this->contact_value,
            'is_primary' => $this->is_primary,
            'is_verified' => $this->is_verified,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
