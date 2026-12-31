<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Support;

use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Resolves a human-readable display label for any Entity record across
 * resources and tables without exposing raw numeric identifiers.
 */
final class EntityLabelResolver
{
    /**
     * Resolve the best readable label from an Entity's eager-loaded relations.
     *
     * Priority:
     * 1. Linked User translated name / username.
     * 2. Linked Store commercial name / slug.
     * 3. First linked Actor display_name.
     * 4. Linked Taxonomy entityType name + ID disambiguator.
     * 5. Fallback `#id`.
     *
     * @param  Entity|null  $entity  The loaded Entity instance.
     * @param  int|null  $fallbackId  Optional ID fallback when the entity relation is not loaded.
     * @return string|null
     */
    public static function resolve(?Entity $entity, ?int $fallbackId = null): ?string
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

    /**
     * Standard eager-load relation list required by resolve() to avoid N+1 queries.
     *
     * @param  string  $prefix  Relation prefix on the parent model (e.g. 'entity', 'context', or '').
     * @return list<string>
     */
    public static function eagerLoads(string $prefix = ''): array
    {
        $dot = $prefix !== '' ? "{$prefix}." : '';

        return [
            "{$dot}user",
            "{$dot}store",
            "{$dot}actors",
            "{$dot}entityType",
        ];
    }
}
