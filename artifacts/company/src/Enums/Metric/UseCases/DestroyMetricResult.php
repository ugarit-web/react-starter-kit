<?php

namespace Ugarit\Artifacts\Company\Enums\Metric\UseCases;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Symfony\Component\HttpFoundation\Response;

/**
 * Result enum describing the outcome of the Destroy Metric use case.
 *
 * Provides a standardized contract for:
 * - localized UI feedback
 * - HTTP response mapping
 * - success state checks
 *
 * Ensures consistent communication between the application
 * and presentation layers.
 */
enum DestroyMetricResult: int implements ResultContract
{
    /**
     * Metric deleted successfully.
     */
    case SUCCESS = 1;

    /**
     * Unspecified failure during the deletion process.
     */
    case FAILED = 2;

    /**
     * Provided DTO was invalid or incomplete.
     */
    case FAILED_INVALID_DTO = 3;

    /**
     * Localized title describing the result.
     */
    public function title(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS            => trans('responses.deleted.title', $context),
            self::FAILED             => trans('responses.failed_deleted.title', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.title'),
        };
    }

    /**
     * Localized message describing the result details.
     */
    public function message(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS            => trans('responses.deleted.message', $context),
            self::FAILED             => trans('responses.failed_deleted.message', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.message'),
        };
    }

    /**
     * UI feedback variant associated with the result.
     */
    public function variant(): Variant
    {
        return match ($this) {
            self::SUCCESS            => Variant::SUCCESS,
            self::FAILED,
            self::FAILED_INVALID_DTO => Variant::ERROR,
        };
    }

    /**
     * HTTP status code corresponding to the result.
     */
    public function statusCode(): int
    {
        return match ($this) {
            self::SUCCESS            => Response::HTTP_OK,
            self::FAILED,
            self::FAILED_INVALID_DTO => Response::HTTP_BAD_REQUEST,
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
