<?php

namespace Ugarit\Artifacts\Company\Policies\Department;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Department;

/**
 * Who may do what with departments; the abilities the Department capabilities declare with #[Authorize].
 */
class DepartmentPolicy
{
    /**
     * List departments.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a department.
     *
     * @param  Actor  $actor
     * @param  Department  $department
     * @return bool
     */
    public function view(Actor $actor, Department $department): bool
    {
        return true;
    }

    /**
     * Create a department.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a department.
     *
     * @param  Actor  $actor
     * @param  Department  $department
     * @return bool
     */
    public function update(Actor $actor, Department $department): bool
    {
        return true;
    }

    /**
     * Save a department: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Department|null  $department
     * @return bool
     */
    public function save(Actor $actor, ?Department $department = null): bool
    {
        return $department === null ? $this->create($actor) : $this->update($actor, $department);
    }

    /**
     * Delete a department.
     *
     * @param  Actor  $actor
     * @param  Department  $department
     * @return bool
     */
    public function delete(Actor $actor, Department $department): bool
    {
        return true;
    }
}
