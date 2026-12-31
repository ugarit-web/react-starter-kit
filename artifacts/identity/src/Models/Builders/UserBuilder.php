<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models\Builders;

use Heritage\Database\Eloquent\Builder;

/**
 * Class UserBuilder
 *
 * Custom Eloquent query builder for the User model, providing transparent resolution
 * of contact channels (such as email) and entity primary keys across the unified entity graph.
 *
 * @template TModelClass of \Ugarit\Artifacts\Users\Models\User
 * @extends Builder<TModelClass>
 */
class UserBuilder extends Builder
{
    /**
     * Add a basic where clause to the query, intercepting virtual entity attributes.
     *
     * @param mixed $column Column name or expression.
     * @param mixed $operator Comparison operator or value when 2 arguments passed.
     * @param mixed $value Comparison value.
     * @param string $boolean Boolean operator ('and' or 'or').
     * @return $this
     */
    public function where($column, $operator = null, $value = null, $boolean = 'and')
    {
        if ($column === 'email') {
            $numArgs = func_num_args();
            $relationCallback = function ($query) use ($operator, $value, $numArgs) {
                if ($numArgs === 2) {
                    $query->where('contact_value', '=', $operator);
                } else {
                    $query->where('contact_value', $operator, $value);
                }
            };

            return $boolean === 'or'
                ? $this->orWhereHas('entity.contacts', $relationCallback)
                : $this->whereHas('entity.contacts', $relationCallback);
        }

        if ($column === 'id' || $column === 'users.id') {
            $column = 'entity_id';
        }

        return parent::where($column, $operator, $value, $boolean);
    }
}
