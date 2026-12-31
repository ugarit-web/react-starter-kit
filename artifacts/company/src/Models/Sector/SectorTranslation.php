<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Models\Sector;

use Heritage\Database\Eloquent\ModelTranslation;

/**
 * Eloquent model representing a Sector translation record.
 *
 * Extends ModelTranslation to automatically inherit:
 * - Table name convention resolution (sector_translations)
 * - Parent model relation and dynamic properties ($sectorTranslation->sector)
 * - Locale relation and resolution ($sectorTranslation->locale)
 * - Disabled timestamps ($timestamps = false)
 * - Automatic factory resolution (SectorTranslationFactory)
 */
class SectorTranslation extends ModelTranslation
{
    /**
     * Mass-assignable attributes.
     *
     * Note: 'sector_id' and 'locale_id' are automatically
     * handled as fillable by ModelTranslation.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
