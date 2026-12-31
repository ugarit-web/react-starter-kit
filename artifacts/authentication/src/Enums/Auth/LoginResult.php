<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Enums\Auth;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result outcomes for user authentication flows.
 */
enum LoginResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'authenticated';

    case SUCCESS = 1;
    case INVALID_CREDENTIALS = 2;
    case ACCOUNT_LOCKED = 3;
    case ACCOUNT_INACTIVE = 4;
    case USER_NOT_FOUND = 5;
    case REQUIRES_USER_VERIFICATION = 6;
    case ACTOR_NOT_AUTHORIZED = 7;

    /**
     * Determine if the result indicates a successful login.
     *
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }
}
