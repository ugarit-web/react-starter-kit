<?php

namespace Ugarit\Artifacts\Company\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Department: a non-translated unit belonging to one Branch.
 */
class Department extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'branch_id',
        'slug',
        'name',
        'active',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'branch_id' => 'integer',
        'active' => 'boolean',
    ];

    /**
     * The branch the department belongs to.
     *
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
