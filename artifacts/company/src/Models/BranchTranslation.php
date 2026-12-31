<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Models;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Branch translation record (branch_translations).
 *
 * Lives next to Branch, so Branch::translations() uses it by convention. ModelTranslation provides:
 * - the parent relation ($branchTranslation->branch) and touching the branch's updated_at
 * - the locale column and code ($branchTranslation->getLocaleCode())
 * - the row's own timestamps
 *
 * Deleted translations are soft deleted; setting the locale again restores its row.
 */
class BranchTranslation extends ModelTranslation
{
    use SoftDeletes;

    /**
     * Mass-assignable attributes ('branch_id' and the locale column are added by ModelTranslation).
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
