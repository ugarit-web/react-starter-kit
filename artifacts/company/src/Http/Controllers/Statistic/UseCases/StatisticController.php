<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Statistic\UseCases;

use ReflectionException;
use Heritage\Enums\Responders\ResponderType;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\DestroyStatisticDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\EditStatisticDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\SaveStatisticDTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\ShowStatisticDTO;
use Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\DestroyStatisticRequest;
use Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\StoreStatisticRequest;
use Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\UpdateStatisticRequest;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\CreateStatisticUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\DestroyStatisticUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\EditStatisticUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\IndexStatisticsUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\SaveStatisticUseCase;
use Ugarit\Artifacts\Company\Services\Statistic\UseCases\ShowStatisticUseCase;

/**
 * Handles HTTP endpoints for Statistic use cases.
 *
 * This controller is intentionally thin:
 * - validates input via Form Requests
 * - maps input/models into DTOs
 * - delegates execution to the corresponding Use Case
 * - selects the appropriate responder (e.g., Inertia view or redirect)
 */
class StatisticController extends Controller
{
    /**
     * List statistics (Inertia index view).
     */
    public function index()
    {
        return $this->execute(
            IndexStatisticsUseCase::class,
            null,
            ResponderType::INERTIA,
            'company::statistic/Index',
        );
    }

    /**
     * Render the create statistic form (Inertia create view).
     */
    public function create()
    {
        return $this->execute(
            CreateStatisticUseCase::class,
            null,
            ResponderType::INERTIA,
            'company::statistic/Create',
        );
    }

    /**
     * Create a statistic using validated input mapped into a Save DTO.
     *
     * @param StoreStatisticRequest $request Validated creation payload.
     * @return mixed
     * @throws ReflectionException
     */
    public function store(StoreStatisticRequest $request)
    {
        return $this->execute(
            SaveStatisticUseCase::class,
            SaveStatisticDTO::fromArray($request->validated()),
        );
    }

    /**
     * Show a single statistic (Inertia show view).
     *
     * @param Statistic $statistic Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function show(Statistic $statistic)
    {
        return $this->execute(
            ShowStatisticUseCase::class,
            ShowStatisticDTO::fromModel($statistic, true),
            ResponderType::INERTIA,
            'company::statistic/Show',
        );
    }

    /**
     * Render the edit form for the given statistic (Inertia edit view).
     *
     * @param Statistic $statistic Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function edit(Statistic $statistic)
    {
        return $this->execute(
            EditStatisticUseCase::class,
            EditStatisticDTO::fromModel($statistic, true),
            ResponderType::INERTIA,
            'company::statistic/Edit'
        );
    }

    /**
     * Update a statistic using validated input and the bound target model.
     *
     * The DTO is built from request data, then linked to the target model
     * to enable update semantics inside the use case.
     *
     * @param UpdateStatisticRequest $request Validated update payload.
     * @param Statistic $statistic Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function update(UpdateStatisticRequest $request, Statistic $statistic)
    {
        return $this->execute(
            SaveStatisticUseCase::class,
            SaveStatisticDTO::fromArray($request->validated())->setModel($statistic)
        );
    }

    /**
     * Delete a statistic using confirmation input and redirect to index.
     *
     * Uses a redirect responder to return the user to the listing route.
     *
     * @param DestroyStatisticRequest $request Validated deletion payload.
     * @param Statistic $statistic Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function destroy(DestroyStatisticRequest $request, Statistic $statistic)
    {
        return $this->execute(
            DestroyStatisticUseCase::class,
            DestroyStatisticDTO::fromArray($request->validated())->setModel($statistic),
            ResponderType::REDIRECT_TO_ROUTE,
            null,
            'statistic.index'
        );
    }
}
