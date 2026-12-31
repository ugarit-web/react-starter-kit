<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Enums\Auth;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result outcomes for password reset operations.
 */
enum ResetPasswordResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'password_reset';

    case SUCCESS = 1;
    case INVALID_TOKEN = 2;
    case TOKEN_EXPIRED = 3;
    case USER_NOT_FOUND = 4;
    case PASSWORD_REUSED = 5;
    case FAILED = 6;

    /**
     * Determine if the result indicates a successful password reset.
     *
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }
}
