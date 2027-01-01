<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Contracts\Repositories\User;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Users\Models\UserTranslation;

/**
 * Contract for persistence operations on UserTranslation records.
 *
 * @extends ModelRepositoryInterface<UserTranslation>
 */
interface UserTranslationRepositoryInterface extends ModelRepositoryInterface
{
    /**
     * Create or update a user's translation row for the given locale.
     *
     * @param  int  $userEntityId  The owning user's entity_id primary key.
     * @param  int  $localeId  The target locale identifier.
     * @param  array{name: string, bio?: string|null}  $attributes  Translated field values.
     * @return UserTranslation
     */
    public function upsertForLocale(int $userEntityId, int $localeId, array $attributes): UserTranslation;

    /**
     * Delete a user's translation row for the given locale.
     *
     * @param  int  $userEntityId  The owning user's entity_id primary key.
     * @param  int  $localeId  The target locale identifier.
     * @return bool
     */
    public function deleteForLocale(int $userEntityId, int $localeId): bool;
}
