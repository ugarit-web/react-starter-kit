<?php

namespace Ugarit\Artifacts\Company\Enums\Statistic\UseCases;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Symfony\Component\HttpFoundation\Response;

/**
 * Result enum describing the outcome of the Edit Statistic(s) use case.
 *
 * Provides a standardized contract for:
 * - localized UI feedback
 * - HTTP response mapping
 * - success state checks
 *
 * Ensures consistent communication between the application
 * and presentation layers.
 */
enum EditStatisticResult: int implements ResultContract
{
    /**
     * Statistic edited successfully.
     */
    case SUCCESS = 1;

    /**
     * Unspecified failure during the edit process.
     */
    case FAILED = 2;

    /**
     * Provided DTO was invalid or incomplete.
     */
    case FAILED_INVALID_DTO = 3;

    /**
     * Target statistic model was invalid or not found.
     */
    case FAILED_INVALID_MODEL = 4;

    /**
     * Localized title describing the result.
     */
    public function title(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.edited.title', $context),
            self::FAILED => trans('responses.failed_edited.title', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.title'),
            self::FAILED_INVALID_MODEL => trans('responses.failed_invalid_model.title'),
        };
    }

    /**
     * Localized message describing the result details.
     */
    public function message(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.edited.message', $context),
            self::FAILED => trans('responses.failed_edited.message', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.message'),
            self::FAILED_INVALID_MODEL => trans('responses.failed_invalid_model.message'),
        };
    }

    /**
     * UI feedback variant associated with the result.
     */
    public function variant(): Variant
    {
        return match ($this) {
            self::SUCCESS => Variant::SUCCESS,
            self::FAILED,
            self::FAILED_INVALID_DTO,
            self::FAILED_INVALID_MODEL => Variant::ERROR,
        };
    }

    /**
     * HTTP status code corresponding to the result.
     */
    public function statusCode(): int
    {
        return match ($this) {
            self::SUCCESS => Response::HTTP_OK,
            self::FAILED,
            self::FAILED_INVALID_DTO,
            self::FAILED_INVALID_MODEL => Response::HTTP_BAD_REQUEST,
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
