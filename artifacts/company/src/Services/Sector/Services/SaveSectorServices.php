<?php

namespace Ugarit\Artifacts\Company\Services\Sector\Services;

use Exception;
use Heritage\DTOs\DTO;
use Ugarit\Artifacts\I18n\Helpers\LocaleHelper;
use Heritage\Responses\Outcome;
use Heritage\Services\Service;
use Ugarit\Artifacts\Company\DTOs\Sector\Services\SaveSectorDTO as SaveSectorServiceDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\SaveSectorDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation\DestroySectorTranslationDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation\SaveSectorTranslationDTO;
use Ugarit\Artifacts\Company\Enums\Sector\Services\SaveSectorResult as SaveSectorServiceResult;
use Ugarit\Artifacts\Company\Responses\Sector\Services\SaveSectorResponse as SaveSectorServiceResponse;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\SaveSectorUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\Translation\DestroySectorTranslationUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\Translation\SaveSectorTranslationUseCase;
use Throwable;

/**
 * Service responsible for orchestrating the Sector save workflow.
 *
 * Responsibilities:
 * - Persist the Sector entity through the dedicated UseCase.
 * - Synchronize translations to match the incoming request.
 * - Ensure the operation is atomic via a DB transaction.
 *
 * This service coordinates multiple UseCases and does not contain domain rules itself.
 */
class SaveSectorServices extends Service
{
    public function __construct(
        protected SaveSectorUseCase $saveSectorUseCase,
        protected SaveSectorTranslationUseCase $saveSectorTranslationUseCase,
        protected DestroySectorTranslationUseCase $destroySectorTranslationUseCase
    ) {}

    /**
     * Execute the save workflow for Sector + translations.
     *
     * Flow:
     * 1. Validate service DTO boundary.
     * 2. Persist Sector via UseCase.
     * 3. Synchronize translations (delete missing / create or update existing).
     * 4. Return typed response reflecting the outcome.
     * @throws Throwable
     */
    public function handle(?DTO $data): Outcome
    {
        // Ensure this service receives only its expected DTO boundary.
        if (!$data instanceof SaveSectorServiceDTO) {
            return new SaveSectorServiceResponse(
                SaveSectorServiceResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            // Execute the full workflow within a transaction so Sector and translations stay consistent.
            return $this->transaction(function () use ($data) {

                /*
                 |--------------------------------------------------------------------------
                 | STEP 1: Persist Sector Core Entity
                 |--------------------------------------------------------------------------
                 | Convert the service DTO into the UseCase DTO boundary.
                 | This isolates application orchestration from domain persistence logic.
                 */
                $useCaseDTO = SaveSectorDTO::fromDTO($data);

                // If editing, pass the existing model to the UseCase.
                if ($data->getModel()) {
                    $useCaseDTO->setModel($data->getModel());
                }

                // Execute the persistence UseCase.
                $sectorResponse = $this->saveSectorUseCase->handle($useCaseDTO);

                // Dispatch UI feedback side effect (toast notification).
                $sectorResponse->toast()?->flash();

                // Abort transaction if the main entity failed to persist.
                if (!$sectorResponse->result->isSuccess()) {
                    return new SaveSectorServiceResponse(
                        SaveSectorServiceResult::FAILED_MODEL_SAVE,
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

                                $deleteTranslationDTO = DestroySectorTranslationDTO::fromArray([
                                    'name_confirmation' => $translation->name,
                                ])->setModel($translation);

                                $destroyResponse =
                                    $this->destroySectorTranslationUseCase->handle($deleteTranslationDTO);

                                // Dispatch deletion feedback.
                                $destroyResponse->toast()?->flash();

                                // Abort the entire operation if deletion fails.
                                if (!$destroyResponse->isSuccess()) {
                                    return new SaveSectorServiceResponse(
                                        SaveSectorServiceResult::FAILED_TRANSLATION_DESTROY,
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
                            $translationDTO = SaveSectorTranslationDTO::fromArray([
                                'name' => $name,
                            ])->setModel($translationModel);
                        } else {
                            // Create a new translation linked to the persisted Sector.
                            $translationDTO = SaveSectorTranslationDTO::fromArray([
                                'name' => $name,
                                'sector_id' => $sectorResponse->data->id,
                                'locale_id' => $localeId,
                            ]);
                        }

                        // Persist translation via dedicated UseCase.
                        $translationResponse =
                            $this->saveSectorTranslationUseCase->handle($translationDTO);

                        // Dispatch translation feedback.
                        $translationResponse->toast()?->flash();

                        // Abort if any translation fails.
                        if (!$translationResponse->result->isSuccess()) {
                            return new SaveSectorServiceResponse(
                                SaveSectorServiceResult::FAILED,
                                $sectorResponse->data
                            );
                        }
                    }

                    // All translations synchronized successfully.
                    return new SaveSectorServiceResponse(
                        SaveSectorServiceResult::SUCCESS,
                        $sectorResponse->data
                    );
                }

                /*
                 |--------------------------------------------------------------------------
                 | STEP 3: No translations provided
                 |--------------------------------------------------------------------------
                 | Sector saved successfully without translation updates.
                 */
                return new SaveSectorServiceResponse(
                    SaveSectorServiceResult::SUCCESS_NO_TRANSLATION,
                    $sectorResponse->data
                );
            });

        } catch (Exception) {
            // Any unexpected exception results in a generic failure response.
            return new SaveSectorServiceResponse(
                SaveSectorServiceResult::FAILED,
                null
            );
        }
    }
}
