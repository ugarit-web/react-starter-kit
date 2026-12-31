<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Statistic\UseCases;

use ReflectionException;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\DestroyStatisticTranslationDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\SaveStatisticTranslationDTO;
use Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\Translation\DestroyStatisticTranslationRequest;
use Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\Translation\StoreStatisticTranslationRequest;
use Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\Translation\UpdateStatisticTranslationRequest;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;
use Ugarit\Artifacts\Company\Models\Statistic\StatisticTranslation;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\Translation\DestroyStatisticTranslationUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\Translation\SaveStatisticTranslationUseCase;

/**
 * Handles HTTP endpoints for Statistic translation use cases (nested resource).
 *
 * Architectural role (Thin Controller):
 * - Validates input via FormRequests (validation boundary).
 * - Maps validated data into DTOs (DTO boundary).
 * - Delegates execution to UseCases (business logic).
 *
 * Routing:
 * - All actions are scoped under a parent Statistic (statistics/{statistic}/translations).
 */
class StatisticTranslationController extends Controller
{
    /**
     * List translations for the given Statistic.
     *
     * Intended flow (future):
     * - Resolve parent Statistic via route-model binding.
     * - Delegate to an Index/List UseCase (e.g., IndexStatisticTranslationsUseCase).
     * - Return a ResourceCollection projection for the UI/API.
     *
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @return void
     */
    public function index(Statistic $statistic)
    {
        // Intentionally left blank (future implementation).
        // Expected output: collection of translations scoped to $statistic.
    }

    /**
     * Prepare the "create translation" view/workflow for the given Statistic.
     *
     * Intended flow (future):
     * - Resolve parent Statistic via route-model binding.
     * - Delegate to a Create/Prepare UseCase (no persistence).
     * - Return any required defaults/options for the UI (e.g., locales list).
     *
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @return void
     */
    public function create(Statistic $statistic)
    {
        // Intentionally left blank (future implementation).
        // Expected output: create form payload / defaults / available locales.
    }

    /**
     * Create a translation scoped to the given Statistic.
     *
     * The statistic_id is injected from the parent route-model binding
     * to prevent relying on client-supplied foreign keys.
     *
     * Flow:
     * FormRequest (validated input boundary) →
     * SaveStatisticTranslationDTO (DTO boundary) →
     * SaveStatisticTranslationUseCase →
     * typed response.
     *
     * @param StoreStatisticTranslationRequest $request Validated creation payload.
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function store(StoreStatisticTranslationRequest $request, Statistic $statistic)
    {
        return $this->execute(
            SaveStatisticTranslationUseCase::class,
            SaveStatisticTranslationDTO::fromArray(array_merge($request->validated(), [
                'statistic_id' => $statistic->id,
            ])),
        );
    }

    /**
     * Show a specific translation details under the given Statistic.
     *
     * Intended flow (future):
     * - Resolve parent Statistic + target StatisticTranslation via route-model binding.
     * - Delegate to a Show UseCase (read-only).
     * - Return a Details Resource projection for the UI/API.
     *
     * Notes:
     * - Nested signature suggests scoping; ensure the translation actually belongs to the statistic
     *   (either via route constraints, custom binding, or inside the UseCase).
     *
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @param StatisticTranslation $statisticTranslation Target model resolved via route-model binding.
     * @return void
     */
    public function show(Statistic $statistic, StatisticTranslation $statisticTranslation)
    {
        // Intentionally left blank (future implementation).
        // Expected output: translation details resource scoped to $statistic.
    }

    /**
     * Prepare the "edit translation" view/workflow.
     *
     * Intended flow (future):
     * - Resolve parent Statistic + target translation.
     * - Delegate to an Edit/Prepare UseCase (read-only).
     * - Return translation details + any required UI options (e.g., locale info).
     *
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @param StatisticTranslation $statisticTranslation Target model resolved via route-model binding.
     * @return void
     */
    public function edit(Statistic $statistic, StatisticTranslation $statisticTranslation)
    {
        // Intentionally left blank (future implementation).
        // Expected output: edit form payload for the translation.
    }

    /**
     * Update an existing translation for the given Statistic.
     *
     * The DTO is built from validated input and then bound to the target translation model
     * to enforce update semantics within the use case.
     *
     * Flow:
     * FormRequest (validated input boundary) →
     * SaveStatisticTranslationDTO (DTO boundary) + setModel(target translation) →
     * SaveStatisticTranslationUseCase →
     * typed response.
     *
     * @param UpdateStatisticTranslationRequest $request Validated update payload.
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @param StatisticTranslation $statisticTranslation Target translation resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function update(
        UpdateStatisticTranslationRequest $request,
        Statistic $statistic,
        StatisticTranslation $statisticTranslation
    ) {
        return $this->execute(
            SaveStatisticTranslationUseCase::class,
            SaveStatisticTranslationDTO::fromArray($request->validated())->setModel($statisticTranslation),
        );
    }

    /**
     * Delete an existing translation for the given Statistic.
     *
     * Uses confirmation input (DTO) and binds it to the target translation model
     * to safely execute the destructive operation in the use case layer.
     *
     * Flow:
     * FormRequest (validated input boundary) →
     * DestroyStatisticTranslationDTO (DTO boundary) + setModel(target translation) →
     * DestroyStatisticTranslationUseCase →
     * typed response.
     *
     * @param DestroyStatisticTranslationRequest $request Validated deletion payload.
     * @param Statistic $statistic Parent model resolved via route-model binding.
     * @param StatisticTranslation $statisticTranslation Target translation resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function destroy(
        DestroyStatisticTranslationRequest $request,
        Statistic $statistic,
        StatisticTranslation $statisticTranslation
    ) {
        return $this->execute(
            DestroyStatisticTranslationUseCase::class,
            DestroyStatisticTranslationDTO::fromArray($request->validated())->setModel($statisticTranslation),
        );
    }
}
