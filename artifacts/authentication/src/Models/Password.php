<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Models;

use Heritage\Database\Eloquent\Builder;
use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Heritage\Support\Carbon;
use Heritage\Support\Facades\Hash;
use InvalidArgumentException;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Eloquent model acting as the Centralized Password Manager.
 *
 * Provides enterprise-grade password governance:
 * - Secure argon2id / bcrypt hashing and automatic rehashing.
 * - Anti-password reuse verification across historical passwords.
 * - Brute-force throttling and account lockout control.
 * - Expiration and password rotation policies.
 * - Compromised / revoked password state tracking.
 *
 * @property int $id
 * @property int $user_id
 * @property string $hash
 * @property string $algorithm
 * @property bool $is_current
 * @property string $status
 * @property int $failed_attempts
 * @property Carbon|null $locked_until
 * @property Carbon|null $expires_at
 * @property Carbon|null $password_changed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read User $user
 */
class Password extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'hash',
        'algorithm',
        'is_current',
        'status',
        'failed_attempts',
        'locked_until',
        'expires_at',
        'password_changed_at',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'is_current' => 'boolean',
        'failed_attempts' => 'integer',
        'locked_until' => 'datetime',
        'expires_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    /**
     * The user the password belongs to.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'entity_id');
    }

    /**
     * Scope a query to only include currently active passwords.
     *
     * @param Builder<self> $query
     * @return Builder<self>
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true)->where('status', 'active');
    }

    /**
     * Set and activate a new password for a user, enforcing anti-reuse constraints.
     *
     * @param User|int $user
     * @param string $plainText
     * @param array<string, mixed> $options
     * @return self
     * @throws InvalidArgumentException When the password was used recently.
     */
    public static function setPassword(User|int $user, string $plainText, array $options = []): self
    {
        $userId = $user instanceof User ? $user->entity_id : $user;
        $historyLimit = (int) ($options['history_limit'] ?? 5);

        // Check password history to prevent reuse
        if (static::isReused($userId, $plainText, $historyLimit)) {
            throw new InvalidArgumentException(
                'The specified password has already been used recently. Please choose a different password.'
            );
        }

        // Deactivate all previously active passwords for this user
        static::where('user_id', $userId)
            ->where('is_current', true)
            ->update([
                'is_current' => false,
                'status' => 'superseded',
            ]);

        // Hash and store the newly created password record
        return static::create([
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
    }

    /**
     * Check if a plain-text password matches any of the user's historical passwords.
     *
     * @param User|int $user
     * @param string $plainText
     * @param int $limit Number of recent historical passwords to evaluate.
     * @return bool True if the password matches a previously used hash.
     */
    public static function isReused(User|int $user, string $plainText, int $limit = 5): bool
    {
        $userId = $user instanceof User ? $user->entity_id : $user;

        $history = static::withTrashed()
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
     * Verify a user's plain-text password against the current active record.
     * Handles failed attempt tracking, lockouts, and automatic rehashing.
     *
     * @param User|int $user
     * @param string $plainText
     * @return bool
     */
    public static function verify(User|int $user, string $plainText): bool
    {
        $userId = $user instanceof User ? $user->entity_id : $user;

        $record = static::where('user_id', $userId)
            ->where('is_current', true)
            ->first();

        if (! $record || $record->isLocked() || $record->isExpired()) {
            return false;
        }

        if (Hash::check($plainText, $record->hash)) {
            $record->resetFailedAttempts();

            // Rehash if algorithm cost parameters have changed
            if (Hash::needsRehash($record->hash)) {
                $record->update(['hash' => Hash::make($plainText)]);
            }

            return true;
        }

        $record->recordFailedAttempt();

        return false;
    }

    /**
     * Check if the password is currently locked due to excessive failed attempts.
     *
     * @return bool
     */
    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    /**
     * Check if the password has expired according to rotation policy.
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /**
     * Record a failed login attempt and apply temporary lockout if threshold is reached.
     *
     * @param int $maxAttempts
     * @param int $lockoutMinutes
     * @return void
     */
    public function recordFailedAttempt(int $maxAttempts = 5, int $lockoutMinutes = 15): void
    {
        $newAttempts = $this->failed_attempts + 1;
        $updates = ['failed_attempts' => $newAttempts];

        if ($newAttempts >= $maxAttempts) {
            $updates['locked_until'] = Carbon::now()->addMinutes($lockoutMinutes);
        }

        $this->update($updates);
    }

    /**
     * Reset the failed attempts counter and unlock the password record.
     *
     * @return void
     */
    public function resetFailedAttempts(): void
    {
        if ($this->failed_attempts > 0 || $this->locked_until !== null) {
            $this->update([
                'failed_attempts' => 0,
                'locked_until' => null,
            ]);
        }
    }

    /**
     * Mark the password as expired.
     *
     * @return void
     */
    public function markExpired(): void
    {
        $this->update([
            'status' => 'expired',
            'expires_at' => Carbon::now(),
        ]);
    }

    /**
     * Mark the password as compromised and revoke its current status.
     *
     * @return void
     */
    public function markCompromised(): void
    {
        $this->update([
            'status' => 'compromised',
            'is_current' => false,
        ]);
    }
}
