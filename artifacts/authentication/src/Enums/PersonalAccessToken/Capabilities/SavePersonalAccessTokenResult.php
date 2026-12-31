<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Enums\PersonalAccessToken\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Enum SavePersonalAccessTokenResult
 *
 * The results of an action. Feedback is read from `responses.*` by convention, within the
 * group of FEEDBACK (e.g. "translation.saved" reads under `responses.translation.`):
 * SUCCESS reads the FEEDBACK key, SUCCESS_X "{action}_x", FAILED "failed_{action}" and
 * FAILED_X "failed_x". Success cases answer 200, failures 400; override feedbackKey(),
 * feedbackContext(), variant() or statusCode() per case.
 */
enum SavePersonalAccessTokenResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'saved';

    /**
     * Save personal access token succeeded; its feedback reads `responses.saved`.
     */
    case SUCCESS = 1;

    /**
     * Save personal access token failed; its feedback reads `responses.failed_saved`.
     */
    case FAILED = 2;
}
