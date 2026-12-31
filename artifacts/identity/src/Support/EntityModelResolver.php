<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Support;

use Heritage\Database\Eloquent\Model;
use Heritage\Support\Str;
use Ugarit\Artifacts\Identity\Contracts\Models\EntityModelContract;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Identity\Models\VirtualEntity;

/**
 * Resolves a Taxonomy entity type slug to either a concrete single-file Model override
 * (when registered or present by convention) or the shared VirtualEntity wrapper.
 *
 * This enables drop-in specialization with zero surrounding boilerplate rebuilds:
 * placing a single Model file gives it priority automatically.
 */
class EntityModelResolver
{
    /**
     * Explicit map of taxonomy entity type slugs to concrete model classes.
     *
     * @var array<string, class-string<Model>>
     */
    protected array $overrides = [];

    /**
     * Register a concrete Model class override for a given taxonomy entity type slug.
     *
     * @param  string  $typeSlug  The taxonomy type slug (e.g. "individual", "company").
     * @param  class-string<Model>  $modelClass  The concrete Eloquent model class.
     * @return $this
     */
    public function register(string $typeSlug, string $modelClass): static
    {
        $this->overrides[strtolower($typeSlug)] = $modelClass;

        return $this;
    }

    /**
     * Return all explicitly registered type-to-model overrides.
     *
     * @return array<string, class-string<Model>>
     */
    public function overrides(): array
    {
        return $this->overrides;
    }

    /**
     * Resolve the concrete Model class for a type slug, or null when no override exists.
     *
     * Resolution priority:
     * 1. Explicit override registered via register().
     * 2. Convention: Ugarit\Artifacts\{StudlyPlural}\Models\{Studly}.
     * 3. Convention: Ugarit\Artifacts\Identity\Models\{Studly}.
     *
     * @param  string  $typeSlug  The taxonomy type slug.
     * @return class-string<Model>|null
     */
    public function resolveClass(string $typeSlug): ?string
    {
        $key = strtolower(trim($typeSlug));

        if ($key === '') {
            return null;
        }

        // 1. Check explicitly registered single-file overrides first
        if (isset($this->overrides[$key]) && class_exists($this->overrides[$key])) {
            return $this->overrides[$key];
        }

        // 2. Check modular artifact convention (e.g. 'company' -> Ugarit\Artifacts\Companies\Models\Company)
        $studly = Str::studly($key);
        $plural = Str::studly(Str::plural($key));

        $candidates = [
            "Ugarit\\Artifacts\\{$plural}\\Models\\{$studly}",
            "Ugarit\\Artifacts\\Identity\\Models\\{$studly}",
        ];

        foreach ($candidates as $candidate) {
            if (class_exists($candidate) && is_subclass_of($candidate, Model::class)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Resolve the effective class name for a type slug, falling back to VirtualEntity::class.
     *
     * @param  string  $typeSlug  The taxonomy type slug.
     * @return class-string
     */
    public function resolveForType(string $typeSlug): string
    {
        return $this->resolveClass($typeSlug) ?? VirtualEntity::class;
    }

    /**
     * Resolve a concrete EntityModelContract instance for the given Entity record.
     *
     * Uses the concrete override class when it exists and implements EntityModelContract;
     * otherwise returns a dynamic VirtualEntity wrapping the Entity.
     *
     * @param  Entity  $entity  The underlying unified Entity record.
     * @return EntityModelContract
     */
    public function resolve(Entity $entity): EntityModelContract
    {
        $typeSlug = (string) ($entity->entityType?->slug ?? '');
        $overrideClass = $this->resolveClass($typeSlug);

        // If a concrete override exists and implements the unified contract, prefer it directly
        if ($overrideClass !== null && is_subclass_of($overrideClass, EntityModelContract::class)) {
            $instance = $overrideClass::query()->find($entity->id);

            if ($instance instanceof EntityModelContract) {
                return $instance;
            }
        }

        // Fall back to the shared VirtualEntity wrapper backed by Taxonomy + Attributes
        return new VirtualEntity($entity);
    }
}
