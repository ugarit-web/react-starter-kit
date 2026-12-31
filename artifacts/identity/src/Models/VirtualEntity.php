<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

use Heritage\Support\Collection;
use Ugarit\Artifacts\Attributes\Models\Property;
use Ugarit\Artifacts\Attributes\Models\Value;
use Ugarit\Artifacts\Identity\Contracts\Models\EntityModelContract;
use Ugarit\Artifacts\Registry\Models\Model as RegistryModel;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Dynamic virtual model wrapping a unified Entity record.
 *
 * Allows any Taxonomy entity type (e.g. company, institution, organization, ngo)
 * to behave like a standalone model using Property definitions attached to its
 * Taxonomy Type and Value records attached to the Entity instance, with zero
 * dedicated database table or boilerplate slice required.
 */
class VirtualEntity implements EntityModelContract
{
    /**
     * Cached property definitions for this entity's taxonomy type.
     *
     * @var Collection<int, Property>|null
     */
    protected ?Collection $cachedSchema = null;

    /**
     * Cached resolved attribute values keyed by attribute slug.
     *
     * @var array<string, mixed>|null
     */
    protected ?array $cachedValues = null;

    /**
     * Create a new VirtualEntity wrapper for the given Entity instance.
     *
     * @param  Entity  $entity  The underlying unified Entity record.
     */
    public function __construct(
        protected Entity $entity,
    ) {
    }

    /**
     * {@inheritDoc}
     */
    public function entity(): Entity
    {
        return $this->entity;
    }

    /**
     * {@inheritDoc}
     */
    public function entityTypeSlug(): string
    {
        return (string) ($this->entity->entityType?->slug ?? '');
    }

    /**
     * {@inheritDoc}
     */
    public function isVirtual(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function schema(): Collection
    {
        if ($this->cachedSchema !== null) {
            return $this->cachedSchema;
        }

        // Resolve the Registry model identifier for Taxonomy's Type model
        $typeModelId = RegistryModel::query()
            ->where('class_path', Type::class)
            ->value('id');

        if (! $typeModelId || ! $this->entity->entity_type_id) {
            return $this->cachedSchema = new Collection();
        }

        // Load all Property definitions linked to this Entity's taxonomy type
        return $this->cachedSchema = Property::query()
            ->with('attribute')
            ->where('model_id', $typeModelId)
            ->where('propertyable_id', $this->entity->entity_type_id)
            ->get();
    }

    /**
     * {@inheritDoc}
     */
    public function attributeValues(): array
    {
        if ($this->cachedValues !== null) {
            return $this->cachedValues;
        }

        $schema = $this->schema();

        if ($schema->isEmpty()) {
            return $this->cachedValues = [];
        }

        // Resolve the Registry model identifier for Identity's Entity model
        $entityModelId = RegistryModel::query()
            ->where('class_path', Entity::class)
            ->value('id');

        // Fetch stored Value rows for this Entity keyed by property_id
        $storedValues = $entityModelId && $this->entity->exists
            ? Value::query()
                ->where('model_id', $entityModelId)
                ->where('valueable_id', $this->entity->id)
                ->whereIn('property_id', $schema->pluck('id')->all())
                ->get()
                ->keyBy('property_id')
            : new Collection();

        $resolved = [];

        foreach ($schema as $property) {
            $slug = $property->attribute?->slug;

            if (! $slug) {
                continue;
            }

            /** @var Value|null $valueRecord */
            $valueRecord = $storedValues->get($property->id);

            // Prefer stored value when active/present, otherwise fall back to the property default
            $resolved[$slug] = $valueRecord !== null ? $valueRecord->value : $property->default;
        }

        return $this->cachedValues = $resolved;
    }

    /**
     * {@inheritDoc}
     */
    public function validationRules(): array
    {
        $rules = [];

        foreach ($this->schema() as $property) {
            $slug = $property->attribute?->slug;

            if (! $slug) {
                continue;
            }

            $presence = $property->required ? 'required' : 'nullable';
            $baseRules = $property->rules ?: $property->attribute?->rules ?: 'string';

            // Avoid duplicating required/nullable if already declared inside the attribute rule string
            $rules[$slug] = preg_match('/\b(required|nullable)\b/', $baseRules)
                ? $baseRules
                : "{$presence}|{$baseRules}";
        }

        return $rules;
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_merge(
            [
                'id' => $this->entity->id,
                'entity_type_id' => $this->entity->entity_type_id,
                'entity_type' => $this->entityTypeSlug(),
                'status' => $this->entity->status,
                'is_virtual' => true,
            ],
            $this->attributeValues(),
        );
    }

    /**
     * Allow convenient read access to dynamic attribute values or core Entity attributes.
     *
     * @param  string  $name  The attribute slug or Entity column name.
     * @return mixed
     */
    public function __get(string $name): mixed
    {
        $values = $this->attributeValues();

        if (array_key_exists($name, $values)) {
            return $values[$name];
        }

        return $this->entity->getAttribute($name);
    }

    /**
     * Determine if a dynamic attribute value or core Entity attribute is set.
     *
     * @param  string  $name  The attribute slug or Entity column name.
     * @return bool
     */
    public function __isset(string $name): bool
    {
        return array_key_exists($name, $this->attributeValues())
            || isset($this->entity->{$name});
    }
}
