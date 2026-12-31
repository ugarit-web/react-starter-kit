<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Models\Statistic;

use Heritage\Database\Eloquent\ModelTranslation;

/**
 * Eloquent model representing a Statistic translation record.
 *
 * Extends ModelTranslation to automatically inherit:
 * - Table name convention resolution (statistic_translations)
 * - Parent model relation and dynamic properties ($statisticTranslation->statistic)
 * - Locale relation and resolution ($statisticTranslation->locale)
 * - Disabled timestamps ($timestamps = false)
 * - Automatic factory resolution (StatisticTranslationFactory)
 */
class StatisticTranslation extends ModelTranslation
{
    /**
     * Mass-assignable attributes.
     *
     * Note: 'statistic_id' and 'locale_id' are automatically
     * handled as fillable by ModelTranslation.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
