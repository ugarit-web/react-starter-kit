<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Models;

use Heritage\Contracts\Auth\MustVerifyEmail;
use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\Relations\HasOne;
use Heritage\Foundation\Auth\User as Authenticatable;
use Heritage\Notifications\Notifiable;
use Heritage\Support\Carbon;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Users\Database\Factories\UserFactory;

/**
 * Canonical Eloquent model representing an individual human user in the Ugarit Ecosystem.
 *
 * This is the single source of truth for authentication, identity linkage,
 * centralized Argon2id password governance, contact-backed email resolution,
 * localized personal attributes (user_translations), and future API access tokens.
 *
 * @property int $entity_id
 * @property string $username
 * @property string|null $remember_token
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Entity|null $entity
 * @property-read Password|null $currentPassword
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Explicit table name backing the canonical user model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The primary key associated with the table, referencing entities.id.
     *
     * @var string
     */
    protected $primaryKey = 'entity_id';

    /**
     * Indicates that entity_id is supplied by the parent Entity record rather than auto-incremented.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_id',
        'username',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * Explicit foreign key column used by user_translations referencing users.entity_id.
     *
     * @var string
     */
    protected string $translationForeignKey = 'user_id';

    /**
     * Translatable personal identity attributes stored in user_translations.
     *
     * @var list<string>
     */
    protected array $translatable = [
        'name',
        'bio',
    ];

    /**
     * Attributes hidden from array and JSON serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Attribute casting definitions.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'entity_id' => 'integer',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Localized identity attributes (name, bio) stored in user_translations.
     *
     * @return HasMany<UserTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(UserTranslation::class, 'user_id', 'entity_id');
    }

    /**
     * The unified entity record this user account belongs to.
     *
     * @return BelongsTo<Entity, $this>
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }

    /**
     * Historical and active password records managed centrally in the Authentication artifact.
     *
     * @return HasMany<Password, $this>
     */
    public function passwords(): HasMany
    {
        return $this->hasMany(Password::class, 'user_id', 'entity_id')->latest('id');
    }

    /**
     * The currently active password record used for authentication.
     *
     * @return HasOne<Password, $this>
     */
    public function currentPassword(): HasOne
    {
        return $this->hasOne(Password::class, 'user_id', 'entity_id')
            ->where('is_current', true);
    }

    /**
     * Login credentials registered for this user (username, email, phone, OAuth, WebAuthn).
     *
     * @return HasMany<Credential, $this>
     */
    public function credentials(): HasMany
    {
        return $this->hasMany(Credential::class, 'user_id', 'entity_id');
    }

    /**
     * Security login audit logs recorded for this user account.
     *
     * @return HasMany<LoginAudit, $this>
     */
    public function loginAudits(): HasMany
    {
        return $this->hasMany(LoginAudit::class, 'user_id', 'entity_id')->latest('id');
    }

    /**
     * Programmatic API personal access tokens linked polymorphically to this user.
     *
     * @return \Heritage\Database\Eloquent\Relations\MorphMany<PersonalAccessToken, $this>
     */
    public function tokens(): \Heritage\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    /**
     * Get the active password hash from the centralized password manager.
     *
     * @return string|null
     */
    public function getAuthPassword(): ?string
    {
        return $this->currentPassword?->hash;
    }

    /**
     * Set and activate a new password through the centralized password manager with reuse protection.
     *
     * @param  string  $plainText  Raw password to hash and store.
     * @param  array<string, mixed>  $options  Optional rotation/history settings.
     * @return Password
     */
    public function setPassword(string $plainText, array $options = []): Password
    {
        $password = Password::setPassword($this, $plainText, $options);

        // Clear cached password relations so subsequent reads reflect the new active hash.
        $this->unsetRelation('currentPassword');
        $this->unsetRelation('passwords');

        return $password;
    }

    /**
     * Verify a plain-text password against the user's current active password record.
     *
     * @param  string  $plainText  Candidate plain-text password.
     * @return bool
     */
    public function verifyPassword(string $plainText): bool
    {
        return Password::verify($this, $plainText);
    }

    /**
     * Determine whether a candidate password matches any recent historical password.
     *
     * @param  string  $plainText  Candidate plain-text password.
     * @param  int  $limit  Number of recent historical records to compare against.
     * @return bool
     */
    public function isPasswordReused(string $plainText, int $limit = 5): bool
    {
        return Password::isReused($this, $plainText, $limit);
    }

    /**
     * Resolve the user's primary email address from the entity's contact channels.
     *
     * @return string|null
     */
    public function primaryEmail(): ?string
    {
        return $this->entity?->contacts()
            ->where('is_primary', true)
            ->latest('id')
            ->value('contact_value')
            ?? $this->entity?->contacts()
                ->latest('id')
                ->value('contact_value');
    }

    /**
     * Accessor returning the primary email address for framework and UI compatibility.
     *
     * @return string|null
     */
    public function getEmailAttribute(): ?string
    {
        return $this->primaryEmail();
    }

    /**
     * Accessor returning the localized display name, falling back to Actor or username.
     *
     * @return string|null
     */
    public function getNameAttribute(): ?string
    {
        $translated = $this->resolveUserTranslationValue('name');

        if ($translated !== null && $translated !== '') {
            return $translated;
        }

        return $this->entity?->actors()->first()?->display_name ?? $this->username;
    }

    /**
     * Accessor returning the localized biography from user_translations.
     *
     * @return string|null
     */
    public function getBioAttribute(): ?string
    {
        return $this->resolveUserTranslationValue('bio');
    }

    /**
     * Resolve a localized attribute from user_translations, preferring the active locale.
     *
     * @param  string  $attribute  Translatable column name (e.g. 'name', 'bio').
     * @return string|null
     */
    protected function resolveUserTranslationValue(string $attribute): ?string
    {
        $translations = $this->relationLoaded('translations')
            ? $this->getRelation('translations')
            : $this->translations()->get();

        if ($translations->isEmpty()) {
            return null;
        }

        $activeLocaleId = class_exists(\Ugarit\Artifacts\L10n\Helpers\LocaleHelper::class)
            ? \Ugarit\Artifacts\L10n\Helpers\LocaleHelper::getLocaleId()
            : null;

        if ($activeLocaleId !== null) {
            $match = $translations->firstWhere('locale_id', $activeLocaleId);
            $value = $match?->getAttribute($attribute);

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        foreach ($translations as $row) {
            $value = $row->getAttribute($attribute);

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /**
     * Accessor returning the verification timestamp derived from the primary contact channel.
     *
     * @return Carbon|null
     */
    public function getEmailVerifiedAtAttribute(): ?Carbon
    {
        $contact = $this->entity?->contacts()
            ->where('is_primary', true)
            ->first();

        return $contact && $contact->is_verified
            ? ($contact->updated_at ?? Carbon::now())
            : null;
    }

    /**
     * Accessor exposing entity_id as id for generic route and framework compatibility.
     *
     * @return int
     */
    public function getIdAttribute(): int
    {
        return (int) $this->entity_id;
    }

    /**
     * Accessor exposing the current active password hash for compatibility checks.
     *
     * @return string|null
     */
    public function getPasswordAttribute(): ?string
    {
        return $this->relationLoaded('currentPassword') && $this->currentPassword
            ? $this->currentPassword->hash
            : $this->currentPassword()->value('hash');
    }

    /**
     * Get the email address used for password reset notifications.
     *
     * @return string|null
     */
    public function getEmailForPasswordReset(): ?string
    {
        return $this->email;
    }

    /**
     * Determine whether the user's primary contact email has been verified.
     *
     * @return bool
     */
    public function hasVerifiedEmail(): bool
    {
        return (bool) $this->entity?->contacts()
            ->where('is_primary', true)
            ->value('is_verified');
    }

    /**
     * Mark the user's primary email contact as verified.
     *
     * @return bool
     */
    public function markEmailAsVerified(): bool
    {
        $contact = $this->entity?->contacts()
            ->where('is_primary', true)
            ->first();

        if ($contact) {
            $contact->is_verified = true;
            $contact->save();

            return true;
        }

        return false;
    }

    /**
     * Mark the user's primary email contact as unverified.
     *
     * @return bool
     */
    public function markEmailAsUnverified(): bool
    {
        $contact = $this->entity?->contacts()
            ->where('is_primary', true)
            ->first();

        if ($contact) {
            $contact->is_verified = false;
            $contact->save();

            return true;
        }

        return false;
    }

    /**
     * Send the email verification notification to the user's primary contact.
     *
     * @return void
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new \Heritage\Auth\Notifications\VerifyEmail);
    }

    /**
     * Get the email address that should receive verification notifications.
     *
     * @return string
     */
    public function getEmailForVerification(): string
    {
        return (string) $this->email;
    }

    /**
     * Create a new factory instance for the canonical User model.
     *
     * @return UserFactory
     */
    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
