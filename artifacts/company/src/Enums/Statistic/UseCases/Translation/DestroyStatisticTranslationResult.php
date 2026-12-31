<?php

namespace Ugarit\Artifacts\Company\Enums\Statistic\UseCases\Translation;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Actions\Feedback\Variant;
use Symfony\Component\HttpFoundation\Response;

/**
 * Result enum describing the outcome of destroying a Statistic translation.
 *
 * Provides a standardized contract for:
 * - localized UI feedback (title/message)
 * - HTTP response mapping
 * - success state checks
 *
 * Keeps use case outcomes strongly typed and presentation-independent.
 */
enum DestroyStatisticTranslationResult: int implements ResultContract
{
    /**
     * Translation deleted successfully.
     */
    case SUCCESS = 1;

    /**
     * Unspecified failure during deletion.
     */
    case FAILED = 2;

    /**
     * Provided DTO was invalid or incomplete.
     */
    case FAILED_INVALID_DTO = 3;

    /**
     * Confirmation value mismatch (e.g., provided name does not match the stored one).
     */
    case FAILED_NAME_MISMATCH = 4;

    /**
     * Localized title describing the result.
     */
    public function title(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.translation.deleted.title', $context),
            self::FAILED => trans('responses.translation.failed_deleted.title', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.title'),
            self::FAILED_NAME_MISMATCH => trans('responses.failed_attribute_mismatch.title', [
                'attribute' => trans('company::statistic.attributes.name.label'),
            ]),
        };
    }

    /**
     * Localized message describing the result details.
     */
    public function message(array $context = []): string
    {
        return match ($this) {
            self::SUCCESS => trans('responses.translation.deleted.message', $context),
            self::FAILED => trans('responses.translation.failed_deleted.message', $context),
            self::FAILED_INVALID_DTO => trans('responses.failed_invalid_dto.message'),
            self::FAILED_NAME_MISMATCH => trans('responses.failed_attribute_mismatch.message', [
                'attribute' => trans('company::statistic.attributes.name.label'),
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
            self::FAILED_NAME_MISMATCH => Variant::ERROR,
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
            self::FAILED_NAME_MISMATCH => Response::HTTP_BAD_REQUEST,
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
