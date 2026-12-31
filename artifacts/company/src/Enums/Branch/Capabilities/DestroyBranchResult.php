<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Destroy Branch capability.
 */
enum DestroyBranchResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'deleted';

    /**
     * Branch deleted successfully.
     */
    case SUCCESS = 1;

    /**
     * The branch could not be deleted.
     */
    case FAILED = 2;

    /**
     * The slug confirmation did not match the branch.
     */
    case FAILED_SLUG_MISMATCH = 4;

    /**
     * The slug mismatch uses the shared attribute-mismatch message.
     *
     * @return string
     */
    protected function feedbackKey(): string
    {
        return match ($this) {
            self::FAILED_SLUG_MISMATCH => 'failed_attribute_mismatch',
            default => $this->conventionalFeedbackKey(),
        };
    }

    /**
     * Name the mismatched attribute in the slug mismatch message.
     *
     * @param  array<string, mixed>  $context  Placeholder values given by the outcome.
     * @return array<string, mixed>
     */
    protected function feedbackContext(array $context): array
    {
        return match ($this) {
            self::FAILED_SLUG_MISMATCH => [...$context, 'attribute' => trans('company::branch.attributes.slug.label')],
            default => $context,
        };
    }
}
