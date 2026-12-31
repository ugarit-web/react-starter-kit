<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Support;

use Heritage\Database\Eloquent\Model;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Resolves a human-readable display label for polymorphic (morphTo) relations
 * such as propertyable, valueable, attachable, and tokenable.
 */
final class PolymorphicLabelResolver
{
    /**
     * Attribute names checked in priority order when resolving a generic model label.
     *
     * @var list<string>
     */
    private const LABEL_ATTRIBUTES = [
        'display_name',
        'name',
        'title',
        'commercial_name',
        'native_name',
        'username',
        'label',
        'slug',
        'code',
    ];

    /**
     * Resolve a readable label for a polymorphic target model, falling back to
     * "Type #id" only when no meaningful textual label exists.
     *
     * @param  mixed  $target  The loaded morphTo model instance, if any.
     * @param  string|null  $morphType  The stored morph class or alias string.
     * @param  int|string|null  $morphId  The stored target primary key.
     * @return string|null
     */
    public static function resolve(mixed $target, ?string $morphType, int|string|null $morphId): ?string
    {
        if ($target instanceof Entity) {
            return EntityLabelResolver::resolve($target, $morphId !== null ? (int) $morphId : null);
        }

        if ($target instanceof Model) {
            foreach (self::LABEL_ATTRIBUTES as $attribute) {
                $value = $target->getAttribute($attribute);

                if (is_string($value) && trim($value) !== '') {
                    return trim($value);
                }
            }

            $base = class_basename($target);
            $key = $target->getKey() ?? $morphId;

            return $key !== null ? "{$base} #{$key}" : $base;
        }

        if ($morphType !== null && $morphId !== null) {
            return class_basename($morphType) . " #{$morphId}";
        }

        return $morphId !== null ? "#{$morphId}" : null;
    }
}
