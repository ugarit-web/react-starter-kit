<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Models;

use Heritage\Database\Eloquent\Model;

/**
 * Eloquent model representing temporary password reset tokens.
 *
 * @property string $email
 * @property string $token
 * @property \Heritage\Support\Carbon|null $created_at
 */
class PasswordResetToken extends Model
{
    /**
     * The database table associated with the model.
     *
     * @var string
     */
    protected $table = 'password_reset_tokens';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'email';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped with created_at and updated_at.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'token',
        'created_at',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
