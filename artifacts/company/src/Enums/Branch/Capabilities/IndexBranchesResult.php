<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Index Branches capability.
 */
enum IndexBranchesResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'loaded';

    /**
     * Branches listed successfully.
     */
    case SUCCESS = 1;

    /**
     * The branches could not be listed.
     */
    case FAILED = 2;
}
