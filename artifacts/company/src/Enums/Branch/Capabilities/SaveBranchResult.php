<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Save Branch capability.
 */
enum SaveBranchResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'saved';

    /**
     * Branch saved successfully.
     */
    case SUCCESS = 1;

    /**
     * Unspecified failure during the save process.
     */
    case FAILED = 2;
}
