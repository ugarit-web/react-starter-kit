<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\Services;

use Exception;
use Heritage\DTOs\DTO;
use Ugarit\Artifacts\I18n\Helpers\LocaleHelper;
use Heritage\Responses\Outcome;
use Heritage\Services\Service;
use Ugarit\Artifacts\Company\DTOs\Statistic\Services\SaveStatisticDTO as SaveStatisticServiceDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\SaveStatisticDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\DestroyStatisticTranslationDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\SaveStatisticTranslationDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\Services\SaveStatisticResult as SaveStatisticServiceResult;
use Ugarit\Artifacts\Company\Responses\Statistic\Services\SaveStatisticResponse as SaveStatisticServiceResponse;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\SaveStatisticUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\Translation\DestroyStatisticTranslationUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\Translation\SaveStatisticTranslationUseCase;
use Throwable;

/**
 * Service responsible for orchestrating the Statistic save workflow.
 *
 * Responsibilities:
 * - Persist the Statistic entity through the dedicated UseCase.
 * - Synchronize translations to match the incoming request.
 * - Ensure the operation is atomic via a DB transaction.
 *
 * This service coordinates multiple UseCases and does not contain domain rules itself.
 */
class SaveStatisticServices extends Service
{
    public function __construct(
        protected SaveStatisticUseCase $saveStatisticUseCase,
        protected SaveStatisticTranslationUseCase $saveStatisticTranslationUseCase,
        protected DestroyStatisticTranslationUseCase $destroyStatisticTranslationUseCase
    ) {}

    /**
     * Execute the save workflow for Statistic + translations.
     *
     * Flow:
     * 1. Validate service DTO boundary.
     * 2. Persist Statistic via UseCase.
     * 3. Synchronize translations (delete missing / create or update existing).
     * 4. Return typed response reflecting the outcome.
     * @throws Throwable
     */
    public function handle(?DTO $data): Outcome
    {
        // Ensure this service receives only its expected DTO boundary.
        if (!$data instanceof SaveStatisticServiceDTO) {
            return new SaveStatisticServiceResponse(
                SaveStatisticServiceResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            // Execute the full workflow within a transaction so Statistic and translations stay consistent.
            return $this->transaction(function () use ($data) {

                /*
                 |--------------------------------------------------------------------------
                 | STEP 1: Persist Statistic Core Entity
                 |--------------------------------------------------------------------------
                 | Convert the service DTO into the UseCase DTO boundary.
                 | This isolates application orchestration from domain persistence logic.
                 */
                $useCaseDTO = SaveStatisticDTO::fromDTO($data);

                // If editing, pass the existing model to the UseCase.
                if ($data->getModel()) {
                    $useCaseDTO->setModel($data->getModel());
                }

                // Execute the persistence UseCase.
                $statisticResponse = $this->saveStatisticUseCase->handle($useCaseDTO);

                // Dispatch UI feedback side effect (toast notification).
                $statisticResponse->toast()?->flash();

                // Abort transaction if the main entity failed to persist.
                if (!$statisticResponse->result->isSuccess()) {
                    return new SaveStatisticServiceResponse(
                        SaveStatisticServiceResult::FAILED_MODEL_SAVE,
                        null
                    );
                }

                /*
                 |--------------------------------------------------------------------------
                 | STEP 2: Synchronize Translations
                 |--------------------------------------------------------------------------
                 | This ensures database translations exactly match the request payload.
                 */
                if (is_array($data->translations) && !empty($data->translations)) {

                    /*
                     |--------------------------------------------------------------
                     | STEP 2A: Cleanup removed translations (update mode only)
                     |--------------------------------------------------------------
                     | Remove any translation that exists in DB but not in request.
                     */
                    if ($data->getModel()) {
                        $requestedLocales = array_keys($data->translations);

                        foreach ($data->getModel()->translations as $translation) {

                            // Resolve locale code for comparison with request locales.
                            $localeCode = LocaleHelper::getLocaleCode($translation->locale_id);

                            // If locale not requested anymore, delete the translation.
                            if (!in_array($localeCode, $requestedLocales)) {

                                $deleteTranslationDTO = DestroyStatisticTranslationDTO::fromArray([
                                    'name_confirmation' => $translation->name,
                                ])->setModel($translation);

                                $destroyResponse =
                                    $this->destroyStatisticTranslationUseCase->handle($deleteTranslationDTO);

                                // Dispatch deletion feedback.
                                $destroyResponse->toast()?->flash();

                                // Abort the entire operation if deletion fails.
                                if (!$destroyResponse->isSuccess()) {
                                    return new SaveStatisticServiceResponse(
                                        SaveStatisticServiceResult::FAILED_TRANSLATION_DESTROY,
                                        null
                                    );
                                }
                            }
                        }
                    }

                    /*
                     |--------------------------------------------------------------
                     | STEP 2B: Apply requested translations
                     |--------------------------------------------------------------
                     | Create or update each translation provided in the request.
                     */
                    foreach ($data->translations as $localeCode => $payload) {

                        // Ignore malformed translation payloads.
                        if (!is_array($payload)) {
                            continue;
                        }

                        // Ignore empty translation names.
                        $name = $payload['name'] ?? null;
                        if (!$name) {
                            continue;
                        }

                        // Resolve locale ID; skip if locale not recognized.
                        $localeId = LocaleHelper::getLocaleId($localeCode);
                        if (!$localeId) {
                            continue;
                        }

                        // Check if a translation already exists for this locale.
                        $translationModel =
                            $data->getModel()?->translations->firstWhere('locale_id', $localeId) ?? null;

                        if ($translationModel) {
                            // Update existing translation.
                            $translationDTO = SaveStatisticTranslationDTO::fromArray([
                                'name' => $name,
                            ])->setModel($translationModel);
                        } else {
                            // Create a new translation linked to the persisted Statistic.
                            $translationDTO = SaveStatisticTranslationDTO::fromArray([
                                'name' => $name,
                                'statistic_id' => $statisticResponse->data->id,
                                'locale_id' => $localeId,
                            ]);
                        }

                        // Persist translation via dedicated UseCase.
                        $translationResponse =
                            $this->saveStatisticTranslationUseCase->handle($translationDTO);

                        // Dispatch translation feedback.
                        $translationResponse->toast()?->flash();

                        // Abort if any translation fails.
                        if (!$translationResponse->result->isSuccess()) {
                            return new SaveStatisticServiceResponse(
                                SaveStatisticServiceResult::FAILED,
                                $statisticResponse->data
                            );
                        }
                    }

                    // All translations synchronized successfully.
                    return new SaveStatisticServiceResponse(
                        SaveStatisticServiceResult::SUCCESS,
                        $statisticResponse->data
                    );
                }

                /*
                 |--------------------------------------------------------------------------
                 | STEP 3: No translations provided
                 |--------------------------------------------------------------------------
                 | Statistic saved successfully without translation updates.
                 */
                return new SaveStatisticServiceResponse(
                    SaveStatisticServiceResult::SUCCESS_NO_TRANSLATION,
                    $statisticResponse->data
                );
            });

        } catch (Exception) {
            // Any unexpected exception results in a generic failure response.
            return new SaveStatisticServiceResponse(
                SaveStatisticServiceResult::FAILED,
                null
            );
        }
    }
}
