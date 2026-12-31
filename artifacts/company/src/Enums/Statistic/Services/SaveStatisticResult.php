<?php

namespace Ugarit\Artifacts\Company\Enums\Statistic\Services;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Symfony\Component\HttpFoundation\Response;

/**
 * Result enum describing the outcome of the Save Statistic service.
 *
 * Provides a standardized contract for:
 * - success/failure state handling
 * - localized UI feedback
 * - HTTP response mapping
 *
 * Ensures service results remain strongly typed and presentation-independent.
 */
enum SaveStatisticResult: int implements ResultContract
{
    /**
     * Statistic and related data saved successfully.
     */
    case SUCCESS = 1;

    /**
     * Statistic saved, but no translations were provided.
     */
    case SUCCESS_NO_TRANSLATION = 2;

    /**
     * Provided DTO was invalid or incomplete.
     */
    case FAILED_INVALID_DTO = 3;

    /**
     * Persisting the Statistic model failed.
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
     * Localized title describing the result.
     */
    public function title(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.saved.title', $context),
            self::SUCCESS_NO_TRANSLATION => trans('responses.saved_no_translation.title', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.title'),
            self::FAILED_MODEL_SAVE => trans('responses.failed_model_save.title'),
            self::FAILED_TRANSLATION_SAVE => trans('responses.failed_translation_save.title'),
            self::FAILED_TRANSLATION_DESTROY => trans('responses.failed_translation_destroy.title'),
            self::FAILED => trans('responses.failed.title'),
        };
    }

    /**
     * Localized message describing the result details.
     */
    public function message(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.saved.message', $context),
            self::SUCCESS_NO_TRANSLATION => trans('responses.saved_no_translation.message', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.message'),
            self::FAILED_MODEL_SAVE => trans('responses.failed_model_save.message'),
            self::FAILED_TRANSLATION_SAVE => trans('responses.failed_translation_save.message'),
            self::FAILED_TRANSLATION_DESTROY => trans('responses.failed_translation_destroy.message'),
            self::FAILED => trans('responses.failed.message'),
        };
    }

    /**
     * UI feedback variant associated with the result.
     */
    public function variant(): Variant
    {
        return match ($this) {
            self::SUCCESS => Variant::SUCCESS,
            self::SUCCESS_NO_TRANSLATION => Variant::INFO,
            self::FAILED_INVALID_DTO,
            self::FAILED_MODEL_SAVE,
            self::FAILED_TRANSLATION_SAVE,
            self::FAILED_TRANSLATION_DESTROY,
            self::FAILED => Variant::ERROR
        };
    }

    /**
     * HTTP status code corresponding to the result.
     */
    public function statusCode(): int
    {
        return match ($this) {
            self::SUCCESS, self::SUCCESS_NO_TRANSLATION => Response::HTTP_OK,
            self::FAILED_INVALID_DTO,
            self::FAILED_MODEL_SAVE,
            self::FAILED_TRANSLATION_SAVE,
            self::FAILED_TRANSLATION_DESTROY,
            self::FAILED => Response::HTTP_BAD_REQUEST,
        };
    }

    /**
     * Determine whether this result represents a successful outcome.
     */
    public function isSuccess(): bool
    {
        return in_array($this, [self::SUCCESS, self::SUCCESS_NO_TRANSLATION]);
    }
}
