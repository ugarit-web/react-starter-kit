<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Enums\ActorRole\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Enum DestroyActorRoleResult
 *
 * The results of an action. Feedback is read from `responses.*` by convention, within the
 * group of FEEDBACK (e.g. "translation.saved" reads under `responses.translation.`):
 * SUCCESS reads the FEEDBACK key, SUCCESS_X "{action}_x", FAILED "failed_{action}" and
 * FAILED_X "failed_x". Success cases answer 200, failures 400; override feedbackKey(),
 * feedbackContext(), variant() or statusCode() per case.
 */
enum DestroyActorRoleResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'deleted';

    /**
     * Destroy actor role succeeded; its feedback reads `responses.deleted`.
     */
    case SUCCESS = 1;

    /**
     * Destroy actor role failed; its feedback reads `responses.failed_deleted`.
     */
    case FAILED = 2;
}
