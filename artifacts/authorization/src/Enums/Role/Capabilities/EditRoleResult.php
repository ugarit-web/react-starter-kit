<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Enums\Role\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Enum EditRoleResult
 *
 * The results of an action. Feedback is read from `responses.*` by convention, within the
 * group of FEEDBACK (e.g. "translation.saved" reads under `responses.translation.`):
 * SUCCESS reads the FEEDBACK key, SUCCESS_X "{action}_x", FAILED "failed_{action}" and
 * FAILED_X "failed_x". Success cases answer 200, failures 400; override feedbackKey(),
 * feedbackContext(), variant() or statusCode() per case.
 */
enum EditRoleResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'edited';

    /**
     * Edit role succeeded; its feedback reads `responses.edited`.
     */
    case SUCCESS = 1;

    /**
     * Edit role failed; its feedback reads `responses.failed_edited`.
     */
    case FAILED = 2;
}
