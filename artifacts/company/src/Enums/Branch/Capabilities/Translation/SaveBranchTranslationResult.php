<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities\Translation;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Save Branch Translation capability.
 */
enum SaveBranchTranslationResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'translation.saved';

    /**
     * Translation saved successfully.
     */
    case SUCCESS = 1;

    /**
     * The translation could not be saved (an unknown locale included).
     */
    case FAILED = 2;
}
