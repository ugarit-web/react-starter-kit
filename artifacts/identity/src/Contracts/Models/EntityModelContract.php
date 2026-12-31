<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Contracts\Models;

use Heritage\Support\Collection;
use Ugarit\Artifacts\Attributes\Models\Property;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Unified contract shared by virtual entity models (backed by Taxonomy + Attributes)
 * and concrete single-file model overrides so upstream layers remain decoupled.
 */
interface EntityModelContract
{
    /**
     * Retrieve the underlying unified Entity record.
     *
     * @return Entity
     */
    public function entity(): Entity;

    /**
     * Retrieve the taxonomy type slug represented by this model (e.g. "company", "ngo", "individual").
     *
     * @return string
     */
    public function entityTypeSlug(): string;

    /**
     * Determine whether this instance is backed by the dynamic VirtualEntity wrapper
     * rather than a concrete single-file model override.
     *
     * @return bool
     */
    public function isVirtual(): bool;

    /**
     * Retrieve the dynamic attribute property definitions attached to this entity type.
     *
     * @return Collection<int, Property>
     */
    public function schema(): Collection;

    /**
     * Retrieve the resolved attribute values keyed by attribute slug, applying defaults when absent.
     *
     * @return array<string, mixed>
     */
    public function attributeValues(): array;

    /**
     * Build the validation rule map derived from the entity type's attached properties and attributes.
     *
     * @return array<string, string>
     */
    public function validationRules(): array;

    /**
     * Convert the resolved entity and its dynamic attributes into a plain array representation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
