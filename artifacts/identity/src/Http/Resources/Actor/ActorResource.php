<?php

namespace Ugarit\Artifacts\Identity\Http\Resources\Actor;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a Actor.
 */
class ActorResource extends JsonResource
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
            'entity_label' => $this->resolveEntityLabel($this->relationLoaded('entity') ? $this->entity : null, $this->entity_id),
            'context_id' => $this->context_id,
            'context_label' => $this->context_id
                ? $this->resolveEntityLabel($this->relationLoaded('context') ? $this->context : null, $this->context_id)
                : null,
            'actor_type_id' => $this->actor_type_id,
            'actor_type_label' => $this->whenLoaded('actorType', fn () => $this->actorType?->name ?? $this->actorType?->slug),
            'is_active' => $this->is_active,
            'display_name' => $this->display_name,
            'bio' => $this->bio,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'translations' => $this->whenLoaded('translations', fn () => (object) $this->translationsToArray()),
        ];
    }

    /**
     * Resolve a human-readable label for a related Entity (user, store, actor, or type).
     *
     * @param  \Ugarit\Artifacts\Identity\Models\Entity|null  $entity  The loaded Entity relation.
     * @param  int|null  $fallbackId  Fallback entity ID when no relation is loaded.
     * @return string|null
     */
    protected function resolveEntityLabel(?\Ugarit\Artifacts\Identity\Models\Entity $entity, ?int $fallbackId): ?string
    {
        if (! $entity) {
            return $fallbackId !== null ? "#{$fallbackId}" : null;
        }

        if ($entity->relationLoaded('user') && $entity->user) {
            $userName = $entity->user->name ?? $entity->user->username;

            if (is_string($userName) && trim($userName) !== '') {
                return trim($userName);
            }
        }

        if ($entity->relationLoaded('store') && $entity->store) {
            $storeName = $entity->store->commercial_name ?? $entity->store->slug;

            if (is_string($storeName) && trim($storeName) !== '') {
                return trim($storeName);
            }
        }

        if ($entity->relationLoaded('actors') && $entity->actors->isNotEmpty()) {
            $actorName = $entity->actors->first()?->display_name;

            if (is_string($actorName) && trim($actorName) !== '') {
                return trim($actorName);
            }
        }

        if ($entity->relationLoaded('entityType') && $entity->entityType) {
            $typeLabel = $entity->entityType->name ?? $entity->entityType->slug;

            if (is_string($typeLabel) && trim($typeLabel) !== '') {
                return trim($typeLabel) . " #{$entity->id}";
            }
        }

        return "#{$entity->id}";
    }
}
