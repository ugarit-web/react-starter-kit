<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

use Heritage\Database\Eloquent\ModelTranslation;

/**
 * Eloquent model representing a Actor translation record.
 *
 * Extends ModelTranslation to automatically inherit:
 * - Table name convention resolution (actor_translations)
 * - Parent model relation and dynamic properties ($actorTranslation->actor)
 * - Locale relation and resolution ($actorTranslation->locale)
 * - Auto-fillable parent foreign key ('actor_id') and locale ('locale_id')
 * - Disabled timestamps ($timestamps = false)
 * - Automatic factory resolution (ActorTranslationFactory)
 */
class ActorTranslation extends ModelTranslation
{
    /**
     * Mass-assignable attributes.
     *
     * Note: 'actor_id' and 'locale_id' are automatically
     * handled as fillable by ModelTranslation.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
