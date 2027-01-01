<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Models;

use Heritage\Database\Eloquent\ModelTranslation;

/**
 * Eloquent model representing a localized translation row for a User account.
 *
 * Stores personal display fields (name, bio) per locale while keeping Actor
 * focused strictly on operational role and context membership.
 */
class UserTranslation extends ModelTranslation
{
    /**
     * Explicit foreign key column referencing users.entity_id.
     *
     * @var string
     */
    protected string $parentForeignKey = 'user_id';

    /**
     * Mass-assignable attributes for user translations.
     *
     * Note: 'user_id' and 'locale_id' are automatically managed by ModelTranslation.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'locale_id',
        'name',
        'bio',
    ];
}
