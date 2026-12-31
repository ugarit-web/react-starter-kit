<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Repositories\Password;

use Heritage\Repositories\ModelRepository;
use Heritage\Support\Carbon;
use Heritage\Support\Facades\Hash;
use InvalidArgumentException;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class PasswordRepository
 *
 * Repository implementation for managing Password entity persistence, Argon2id security,
 * anti-reuse constraints, and brute-force throttling rules.
 *
 * @extends ModelRepository<Password>
 */
class PasswordRepository extends ModelRepository implements PasswordRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param Password $model
     */
    public function __construct(Password $model)
    {
        parent::__construct($model);
    }

    /**
     * Set and activate a new password for a user, superseding previous active passwords.
     *
     * @param User|int $user
     * @param string $plainText
     * @param array<string, mixed> $options
     * @return Password
     *
     * @throws InvalidArgumentException
     */
    public function setPassword(User|int $user, string $plainText, array $options = []): Password
    {
        $userId = $user instanceof User ? $user->entity_id : (int) $user;
        $historyLimit = (int) ($options['history_limit'] ?? 5);

        // 1. Enforce anti-reuse verification across recent passwords
        if ($this->isReused($userId, $plainText, $historyLimit)) {
            throw new InvalidArgumentException(
                'The specified password has already been used recently. Please choose a different password.'
            );
        }

        // 2. Supersede previously active passwords for this user
        $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('is_current', true)
            ->update([
                'is_current' => false,
                'status' => 'superseded',
            ]);

        // 3. Hash and persist the new active password record
        /** @var Password $password */
        $password = $this->model->newQuery()->create([
            'user_id' => $userId,
            'hash' => Hash::make($plainText),
            'algorithm' => (string) ($options['algorithm'] ?? 'argon2id'),
            'is_current' => true,
            'status' => (string) ($options['status'] ?? 'active'),
            'failed_attempts' => 0,
            'locked_until' => null,
            'expires_at' => $options['expires_at'] ?? null,
            'password_changed_at' => Carbon::now(),
        ]);

        return $password;
    }

    /**
     * Verify whether a plain-text password was recently used by the given user.
     *
     * @param User|int $user
     * @param string $plainText
     * @param int $limit
     * @return bool
     */
    public function isReused(User|int $user, string $plainText, int $limit = 5): bool
    {
        $userId = $user instanceof User ? $user->entity_id : (int) $user;

        $history = $this->model->newQuery()
            ->withTrashed()
            ->where('user_id', $userId)
            ->latest('id')
            ->take($limit)
            ->get();

        foreach ($history as $record) {
            if (Hash::check($plainText, $record->hash)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retrieve the currently active password record for a specific user.
     *
     * @param int $userId
     * @return Password|null
     */
    public function findCurrentByUserId(int $userId): ?Password
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('is_current', true)
            ->where('status', 'active')
            ->first();
    }

    /**
     * Record a failed password attempt and conditionally trigger lockout.
     *
     * @param Password $password
     * @param int $maxAttempts
     * @param int $lockoutMinutes
     * @return void
     */
    public function recordFailedAttempt(Password $password, int $maxAttempts = 5, int $lockoutMinutes = 15): void
    {
        $attempts = $password->failed_attempts + 1;
        $lockedUntil = $attempts >= $maxAttempts ? Carbon::now()->addMinutes($lockoutMinutes) : null;

        $password->update([
            'failed_attempts' => $attempts,
            'locked_until' => $lockedUntil,
        ]);
    }

    /**
     * Reset failed authentication attempts counter upon successful login.
     *
     * @param Password $password
     * @return void
     */
    public function resetFailedAttempts(Password $password): void
    {
        if ($password->failed_attempts > 0 || $password->locked_until !== null) {
            $password->update([
                'failed_attempts' => 0,
                'locked_until' => null,
            ]);
        }
    }
}
