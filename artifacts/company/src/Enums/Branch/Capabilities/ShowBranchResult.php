<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Show Branch capability.
 */
enum ShowBranchResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'loaded';

    /**
     * Branch loaded successfully.
     */
    case SUCCESS = 1;

    /**
     * The branch could not be loaded.
     */
    case FAILED = 2;
}
