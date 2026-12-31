<?php

namespace Ugarit\Artifacts\Company\Enums\Branch\Features;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Result enum describing the outcome of the Save Branch feature orchestration workflow.
 */
enum SaveBranchResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * Base translation key under `responses.`.
     */
    const FEEDBACK = 'saved';

    /**
     * Branch and related data saved successfully.
     */
    case SUCCESS = 1;

    /**
     * Branch saved, but no translations were provided.
     */
    case SUCCESS_NO_TRANSLATION = 2;

    /**
     * Persisting the Branch model failed.
     */
    case FAILED_MODEL_SAVE = 4;

    /**
     * Persisting translation records failed.
     */
    case FAILED_TRANSLATION_SAVE = 5;

    /**
     * Removing existing translations failed.
     */
    case FAILED_TRANSLATION_DESTROY = 6;

    /**
     * Unspecified failure during the save process.
     */
    case FAILED = 7;

    /**
     * An unspecified failure uses the generic failure message.
     *
     * @return string
     */
    protected function feedbackKey(): string
    {
        return match ($this) {
            self::FAILED => 'failed',
            default => $this->conventionalFeedbackKey(),
        };
    }

    /**
     * A save without translations is informational, not a full success.
     *
     * @return Variant
     */
    public function variant(): Variant
    {
        return match ($this) {
            self::SUCCESS_NO_TRANSLATION => Variant::INFO,
            default => $this->conventionalVariant(),
        };
    }
}
