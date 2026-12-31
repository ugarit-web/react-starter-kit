<?php

namespace Ugarit\Artifacts\Company\Services\Metric\Services;

use Exception;
use Heritage\DTOs\DTO;
use Heritage\Responses\Outcome;
use Heritage\Services\Service;
use Ugarit\Artifacts\Company\DTOs\Metric\Services\SaveMetricDTO as SaveMetricServiceDTO;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\SaveMetricDTO;
use Ugarit\Artifacts\Company\Enums\Metric\Services\SaveMetricResult as SaveMetricServiceResult;
use Ugarit\Artifacts\Company\Responses\Metric\Services\SaveMetricResponse as SaveMetricServiceResponse;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\SaveMetricUseCase;

/**
 * Service responsible for orchestrating the Metric save workflow.
 *
 * Responsibilities:
 * - Persist the Metric entity through the dedicated UseCase.
 * - Ensure the operation is atomic via a DB transaction.
 *
 * This service coordinates UseCases and does not contain domain rules itself.
 */
class SaveMetricServices extends Service
{
    public function __construct(
        protected SaveMetricUseCase $saveMetricUseCase,
    ) {}

    /**
     * Execute the save workflow for Metric.
     *
     * Flow:
     * 1. Validate service DTO boundary.
     * 2. Persist Metric via UseCase.
     * 3. Return typed response reflecting the outcome.
     */
    public function handle(?DTO $data): Outcome
    {
        // Ensure this service receives only its expected DTO boundary.
        if (!$data instanceof SaveMetricServiceDTO) {
            return new SaveMetricServiceResponse(
                SaveMetricServiceResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            return $this->transaction(function () use ($data) {

                /*
                 |--------------------------------------------------------------------------
                 | STEP 1: Persist Metric Core Entity
                 |--------------------------------------------------------------------------
                 | Convert the service DTO into the UseCase DTO boundary.
                 */
                $useCaseDTO = SaveMetricDTO::fromDTO($data);

                // If editing, pass the existing model to the UseCase.
                if ($data->getModel()) {
                    $useCaseDTO->setModel($data->getModel());
                }

                // Execute the persistence UseCase.
                $metricResponse = $this->saveMetricUseCase->handle($useCaseDTO);

                // Dispatch UI feedback side effect (toast notification).
                $metricResponse->toast()?->flash();

                // Abort transaction if the main entity failed to persist.
                if (!$metricResponse->result->isSuccess()) {
                    return new SaveMetricServiceResponse(
                        SaveMetricServiceResult::FAILED_MODEL_SAVE,
                        null
                    );
                }

                return new SaveMetricServiceResponse(
                    SaveMetricServiceResult::SUCCESS,
                    $metricResponse->data
                );
            });

        } catch (Exception) {
            // Any unexpected exception results in a generic failure response.
            return new SaveMetricServiceResponse(
                SaveMetricServiceResult::FAILED,
                null
            );
        }
    }
}
