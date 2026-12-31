<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Create Branch capability.
 */
enum CreateBranchResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'created';

    /**
     * Branch creation form prepared successfully.
     */
    case SUCCESS = 1;

    /**
     * Unspecified failure while preparing the form.
     */
    case FAILED = 2;
}
