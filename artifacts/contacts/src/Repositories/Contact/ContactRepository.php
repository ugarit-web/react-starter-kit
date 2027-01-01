<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Repositories\Contact;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Contacts\Contracts\Repositories\Contact\ContactRepositoryInterface;
use Ugarit\Artifacts\Contacts\Models\Contact;

/**
 * Persistence of Contact records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Contact>
 */
class ContactRepository extends ModelRepository implements ContactRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Contact  $model
     */
    public function __construct(Contact $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load entity and contact type relations so tables display readable names.
     *
     * @return \Heritage\Database\Eloquent\Builder<Contact>
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            ...\Ugarit\Artifacts\Identity\Support\EntityLabelResolver::eagerLoads('entity'),
            'contactType',
        ]);
    }

    /**
     * Find a contact by its channel value (email or phone).
     *
     * @param string $value
     * @return Contact|null
     */
    public function findByValue(string $value): ?Contact
    {
        return $this->model->newQuery()->where('contact_value', $value)->first();
    }

    /**
     * Determine if a contact exists with the given channel value.
     *
     * @param string $value
     * @return bool
     */
    public function existsByValue(string $value): bool
    {
        return $this->model->newQuery()->where('contact_value', $value)->exists();
    }
}
