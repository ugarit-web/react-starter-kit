<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities\Translation;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Destroy Branch Translation capability.
 */
enum DestroyBranchTranslationResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'translation.deleted';

    /**
     * Translation deleted (or the locale had none).
     */
    case SUCCESS = 1;

    /**
     * The translation could not be deleted.
     */
    case FAILED = 2;
}
