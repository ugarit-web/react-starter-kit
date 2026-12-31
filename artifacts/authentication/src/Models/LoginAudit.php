<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Eloquent model representing a LoginAudit entity.
 */
class LoginAudit extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'identifier',
        'ip_address',
        'user_agent',
        'status',
        'failure_reason',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
    ];

    /**
     * The user the login audit belongs to.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'entity_id');
    }
}
