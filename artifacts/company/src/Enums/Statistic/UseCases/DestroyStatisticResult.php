<?php

namespace Ugarit\Artifacts\Company\Enums\Statistic\UseCases;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Symfony\Component\HttpFoundation\Response;

/**
 * Result enum describing the outcome of the Destroy Statistic use case.
 *
 * Provides a standardized contract for:
 * - localized UI feedback
 * - HTTP response mapping
 * - success state checks
 *
 * Ensures consistent communication between the application
 * and presentation layers.
 */
enum DestroyStatisticResult: int implements ResultContract
{
    /**
     * Statistic deleted successfully.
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
     * Confirmation value mismatch (e.g., provided slug does not match the stored one).
     */
    case FAILED_SLUG_MISMATCH = 4;

    /**
     * Localized title describing the result.
     */
    public function title(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.deleted.title', $context),
            self::FAILED => trans('responses.failed_deleted.title', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.title'),
            self::FAILED_SLUG_MISMATCH => trans('responses.failed_attribute_mismatch.title', [
                'attribute' => trans('company::statistic.attributes.slug.label'),
            ]),
        };
    }

    /**
     * Localized message describing the result details.
     */
    public function message(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.deleted.message', $context),
            self::FAILED => trans('responses.failed_deleted.message', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.message'),
            self::FAILED_SLUG_MISMATCH => trans('responses.failed_attribute_mismatch.message', [
                'attribute' => trans('company::statistic.attributes.slug.label'),
            ]),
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
            self::FAILED_SLUG_MISMATCH => Variant::ERROR,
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
            self::FAILED_SLUG_MISMATCH => Response::HTTP_BAD_REQUEST,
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
