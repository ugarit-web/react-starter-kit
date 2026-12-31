<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Sector\UseCases;

use ReflectionException;
use Heritage\Enums\Responders\ResponderType;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\DestroySectorDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\EditSectorDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\SaveSectorDTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\ShowSectorDTO;
use Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\DestroySectorRequest;
use Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\StoreSectorRequest;
use Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\UpdateSectorRequest;
use Ugarit\Artifacts\Company\Models\Sector\Sector;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\CreateSectorUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\DestroySectorUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\EditSectorUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\IndexSectorsUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\SaveSectorUseCase;
use Ugarit\Artifacts\Company\Services\Sector\UseCases\ShowSectorUseCase;

/**
 * Handles HTTP endpoints for Sector use cases.
 *
 * This controller is intentionally thin:
 * - validates input via Form Requests
 * - maps input/models into DTOs
 * - delegates execution to the corresponding Use Case
 * - selects the appropriate responder (e.g., Inertia view or redirect)
 */
class SectorController extends Controller
{
    /**
     * List sectors (Inertia index view).
     */
    public function index()
    {
        return $this->execute(
            IndexSectorsUseCase::class,
            null,
            ResponderType::INERTIA,
            'company::sector/Index',
        );
    }

    /**
     * Render the create sector form (Inertia create view).
     */
    public function create()
    {
        return $this->execute(
            CreateSectorUseCase::class,
            null,
            ResponderType::INERTIA,
            'company::sector/Create',
        );
    }

    /**
     * Create a sector using validated input mapped into a Save DTO.
     *
     * @param StoreSectorRequest $request Validated creation payload.
     * @return mixed
     * @throws ReflectionException
     */
    public function store(StoreSectorRequest $request)
    {
        return $this->execute(
            SaveSectorUseCase::class,
            SaveSectorDTO::fromArray($request->validated()),
        );
    }

    /**
     * Show a single sector (Inertia show view).
     *
     * @param Sector $sector Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function show(Sector $sector)
    {
        return $this->execute(
            ShowSectorUseCase::class,
            ShowSectorDTO::fromModel($sector, true),
            ResponderType::INERTIA,
            'company::sector/Show',
        );
    }

    /**
     * Render the edit form for the given sector (Inertia edit view).
     *
     * @param Sector $sector Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function edit(Sector $sector)
    {
        return $this->execute(
            EditSectorUseCase::class,
            EditSectorDTO::fromModel($sector, true),
            ResponderType::INERTIA,
            'company::sector/Edit'
        );
    }

    /**
     * Update a sector using validated input and the bound target model.
     *
     * The DTO is built from request data, then linked to the target model
     * to enable update semantics inside the use case.
     *
     * @param UpdateSectorRequest $request Validated update payload.
     * @param Sector $sector Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function update(UpdateSectorRequest $request, Sector $sector)
    {
        return $this->execute(
            SaveSectorUseCase::class,
            SaveSectorDTO::fromArray($request->validated())->setModel($sector)
        );
    }

    /**
     * Delete a sector using confirmation input and redirect to index.
     *
     * Uses a redirect responder to return the user to the listing route.
     *
     * @param DestroySectorRequest $request Validated deletion payload.
     * @param Sector $sector Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function destroy(DestroySectorRequest $request, Sector $sector)
    {
        return $this->execute(
            DestroySectorUseCase::class,
            DestroySectorDTO::fromArray($request->validated())->setModel($sector),
            ResponderType::REDIRECT_TO_ROUTE,
            null,
            'sector.index'
        );
    }
}
