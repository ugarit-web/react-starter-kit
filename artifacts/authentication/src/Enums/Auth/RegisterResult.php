<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Enums\Auth;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result outcomes for entity and user registration flows.
 */
enum RegisterResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'registered';

    case SUCCESS = 1;
    case VALIDATION_FAILED = 2;
    case USERNAME_TAKEN = 3;
    case EMAIL_TAKEN = 4;
    case FAILED = 5;

    /**
     * Determine if the result indicates a successful registration.
     *
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }
}
