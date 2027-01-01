<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Repositories\User;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserTranslationRepositoryInterface;
use Ugarit\Artifacts\Users\Models\UserTranslation;

/**
 * Eloquent persistence implementation for UserTranslation records.
 *
 * @extends ModelRepository<UserTranslation>
 */
class UserTranslationRepository extends ModelRepository implements UserTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  UserTranslation  $model
     */
    public function __construct(UserTranslation $model)
    {
        parent::__construct($model);
    }

    /**
     * Create or update a user's translation row for the given locale.
     *
     * @param  int  $userEntityId  The owning user's entity_id primary key.
     * @param  int  $localeId  The target locale identifier.
     * @param  array{name: string, bio?: string|null}  $attributes  Translated field values.
     * @return UserTranslation
     */
    public function upsertForLocale(int $userEntityId, int $localeId, array $attributes): UserTranslation
    {
        /** @var UserTranslation $translation */
        $translation = $this->model->newQuery()->updateOrCreate(
            [
                'user_id' => $userEntityId,
                'locale_id' => $localeId,
            ],
            [
                'name' => $attributes['name'],
                'bio' => $attributes['bio'] ?? null,
            ],
        );

        return $translation;
    }

    /**
     * Delete a user's translation row for the given locale.
     *
     * @param  int  $userEntityId  The owning user's entity_id primary key.
     * @param  int  $localeId  The target locale identifier.
     * @return bool
     */
    public function deleteForLocale(int $userEntityId, int $localeId): bool
    {
        return (bool) $this->model->newQuery()
            ->where('user_id', $userEntityId)
            ->where('locale_id', $localeId)
            ->delete();
    }
}
