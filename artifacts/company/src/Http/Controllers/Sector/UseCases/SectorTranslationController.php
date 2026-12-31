<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Sector\UseCases;

use ReflectionException;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation\DestroySectorTranslationDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation\SaveSectorTranslationDTO;
use Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\Translation\DestroySectorTranslationRequest;
use Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\Translation\StoreSectorTranslationRequest;
use Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\Translation\UpdateSectorTranslationRequest;
use Ugarit\Artifacts\Company\Models\Sector\Sector;
use Ugarit\Artifacts\Company\Models\Sector\SectorTranslation;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\Translation\DestroySectorTranslationUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\Translation\SaveSectorTranslationUseCase;

/**
 * Handles HTTP endpoints for Sector translation use cases (nested resource).
 *
 * Architectural role (Thin Controller):
 * - Validates input via FormRequests (validation boundary).
 * - Maps validated data into DTOs (DTO boundary).
 * - Delegates execution to UseCases (business logic).
 *
 * Routing:
 * - All actions are scoped under a parent Sector (sectors/{sector}/translations).
 */
class SectorTranslationController extends Controller
{
    /**
     * List translations for the given Sector.
     *
     * Intended flow (future):
     * - Resolve parent Sector via route-model binding.
     * - Delegate to an Index/List UseCase (e.g., IndexSectorTranslationsUseCase).
     * - Return a ResourceCollection projection for the UI/API.
     *
     * @param Sector $sector Parent model resolved via route-model binding.
     * @return void
     */
    public function index(Sector $sector)
    {
        // Intentionally left blank (future implementation).
        // Expected output: collection of translations scoped to $sector.
    }

    /**
     * Prepare the "create translation" view/workflow for the given Sector.
     *
     * Intended flow (future):
     * - Resolve parent Sector via route-model binding.
     * - Delegate to a Create/Prepare UseCase (no persistence).
     * - Return any required defaults/options for the UI (e.g., locales list).
     *
     * @param Sector $sector Parent model resolved via route-model binding.
     * @return void
     */
    public function create(Sector $sector)
    {
        // Intentionally left blank (future implementation).
        // Expected output: create form payload / defaults / available locales.
    }

    /**
     * Create a translation scoped to the given Sector.
     *
     * The sector_id is injected from the parent route-model binding
     * to prevent relying on client-supplied foreign keys.
     *
     * Flow:
     * FormRequest (validated input boundary) →
     * SaveSectorTranslationDTO (DTO boundary) →
     * SaveSectorTranslationUseCase →
     * typed response.
     *
     * @param StoreSectorTranslationRequest $request Validated creation payload.
     * @param Sector $sector Parent model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function store(StoreSectorTranslationRequest $request, Sector $sector)
    {
        return $this->execute(
            SaveSectorTranslationUseCase::class,
            SaveSectorTranslationDTO::fromArray(array_merge($request->validated(), [
                'sector_id' => $sector->id,
            ])),
        );
    }

    /**
     * Show a specific translation details under the given Sector.
     *
     * Intended flow (future):
     * - Resolve parent Sector + target SectorTranslation via route-model binding.
     * - Delegate to a Show UseCase (read-only).
     * - Return a Details Resource projection for the UI/API.
     *
     * Notes:
     * - Nested signature suggests scoping; ensure the translation actually belongs to the sector
     *   (either via route constraints, custom binding, or inside the UseCase).
     *
     * @param Sector $sector Parent model resolved via route-model binding.
     * @param SectorTranslation $sectorTranslation Target model resolved via route-model binding.
     * @return void
     */
    public function show(Sector $sector, SectorTranslation $sectorTranslation)
    {
        // Intentionally left blank (future implementation).
        // Expected output: translation details resource scoped to $sector.
    }

    /**
     * Prepare the "edit translation" view/workflow.
     *
     * Intended flow (future):
     * - Resolve parent Sector + target translation.
     * - Delegate to an Edit/Prepare UseCase (read-only).
     * - Return translation details + any required UI options (e.g., locale info).
     *
     * @param Sector $sector Parent model resolved via route-model binding.
     * @param SectorTranslation $sectorTranslation Target model resolved via route-model binding.
     * @return void
     */
    public function edit(Sector $sector, SectorTranslation $sectorTranslation)
    {
        // Intentionally left blank (future implementation).
        // Expected output: edit form payload for the translation.
    }

    /**
     * Update an existing translation for the given Sector.
     *
     * The DTO is built from validated input and then bound to the target translation model
     * to enforce update semantics within the use case.
     *
     * Flow:
     * FormRequest (validated input boundary) →
     * SaveSectorTranslationDTO (DTO boundary) + setModel(target translation) →
     * SaveSectorTranslationUseCase →
     * typed response.
     *
     * @param UpdateSectorTranslationRequest $request Validated update payload.
     * @param Sector $sector Parent model resolved via route-model binding.
     * @param SectorTranslation $sectorTranslation Target translation resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function update(
        UpdateSectorTranslationRequest $request,
        Sector $sector,
        SectorTranslation $sectorTranslation
    ) {
        return $this->execute(
            SaveSectorTranslationUseCase::class,
            SaveSectorTranslationDTO::fromArray($request->validated())->setModel($sectorTranslation),
        );
    }

    /**
     * Delete an existing translation for the given Sector.
     *
     * Uses confirmation input (DTO) and binds it to the target translation model
     * to safely execute the destructive operation in the use case layer.
     *
     * Flow:
     * FormRequest (validated input boundary) →
     * DestroySectorTranslationDTO (DTO boundary) + setModel(target translation) →
     * DestroySectorTranslationUseCase →
     * typed response.
     *
     * @param DestroySectorTranslationRequest $request Validated deletion payload.
     * @param Sector $sector Parent model resolved via route-model binding.
     * @param SectorTranslation $sectorTranslation Target translation resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function destroy(
        DestroySectorTranslationRequest $request,
        Sector $sector,
        SectorTranslation $sectorTranslation
    ) {
        return $this->execute(
            DestroySectorTranslationUseCase::class,
            DestroySectorTranslationDTO::fromArray($request->validated())->setModel($sectorTranslation),
        );
    }
}
