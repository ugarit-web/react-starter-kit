<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Users\Models\User;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Eloquent model representing a Credential entity.
 */
class Credential extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'credential_type_id',
        'identifier',
        'secret',
        'is_active',
        'expires_at',
        'last_used_at',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'credential_type_id' => 'integer',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'last_used_at' => 'datetime',
    ];

    /**
     * The user the credential belongs to.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'entity_id');
    }

    /**
     * The taxonomy type defining this credential's credential type.
     *
     * @return BelongsTo<Type, $this>
     */
    public function credentialType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'credential_type_id')
            ->where('model', 'credential');
    }
}
