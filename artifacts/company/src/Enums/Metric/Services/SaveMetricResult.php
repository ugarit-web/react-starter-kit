<?php

namespace Ugarit\Artifacts\Company\Enums\Metric\Services;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Symfony\Component\HttpFoundation\Response;

/**
 * Result enum describing the outcome of the Save Metric service.
 *
 * Provides a standardized contract for:
 * - success/failure state handling
 * - localized UI feedback
 * - HTTP response mapping
 *
 * Ensures service results remain strongly typed and presentation-independent.
 */
enum SaveMetricResult: int implements ResultContract
{
    /**
     * Metric saved successfully.
     */
    case SUCCESS = 1;

    /**
     * Provided DTO was invalid or incomplete.
     */
    case FAILED_INVALID_DTO = 2;

    /**
     * Persisting the Metric model failed.
     */
    case FAILED_MODEL_SAVE = 3;

    /**
     * Unspecified failure during the save process.
     */
    case FAILED = 4;

    /**
     * Localized title describing the result.
     */
    public function title(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS            => trans('responses.saved.title', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.title'),
            self::FAILED_MODEL_SAVE  => trans('responses.failed_model_save.title'),
            self::FAILED             => trans('responses.failed.title'),
        };
    }

    /**
     * Localized message describing the result details.
     */
    public function message(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS            => trans('responses.saved.message', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.message'),
            self::FAILED_MODEL_SAVE  => trans('responses.failed_model_save.message'),
            self::FAILED             => trans('responses.failed.message'),
        };
    }

    /**
     * UI feedback variant associated with the result.
     */
    public function variant(): Variant
    {
        return match ($this) {
            self::SUCCESS            => Variant::SUCCESS,
            self::FAILED_INVALID_DTO,
            self::FAILED_MODEL_SAVE,
            self::FAILED             => Variant::ERROR,
        };
    }

    /**
     * HTTP status code corresponding to the result.
     */
    public function statusCode(): int
    {
        return match ($this) {
            self::SUCCESS            => Response::HTTP_OK,
            self::FAILED_INVALID_DTO,
            self::FAILED_MODEL_SAVE,
            self::FAILED             => Response::HTTP_BAD_REQUEST,
        };
    }

    /**
     * Determine whether this result represents a successful outcome.
     */
    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }
}
