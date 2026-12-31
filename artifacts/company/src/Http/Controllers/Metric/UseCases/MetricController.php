<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Metric\UseCases;

use ReflectionException;
use Heritage\Enums\Responders\ResponderType;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\DestroyMetricDTO;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\EditMetricDTO;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\SaveMetricDTO;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\ShowMetricDTO;
use Ugarit\Artifacts\Company\Http\Requests\Metric\UseCases\DestroyMetricRequest;
use Ugarit\Artifacts\Company\Http\Requests\Metric\UseCases\StoreMetricRequest;
use Ugarit\Artifacts\Company\Http\Requests\Metric\UseCases\UpdateMetricRequest;
use Ugarit\Artifacts\Company\Models\Metric\Metric;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\CreateMetricUseCase;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\DestroyMetricUseCase;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\EditMetricUseCase;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\IndexMetricsUseCase;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\SaveMetricUseCase;
use Ugarit\Artifacts\Company\Services\Metric\UseCases\ShowMetricUseCase;

/**
 * Handles HTTP endpoints for Metric use cases.
 *
 * This controller is intentionally thin:
 * - validates input via Form Requests
 * - maps input/models into DTOs
 * - delegates execution to the corresponding Use Case
 * - selects the appropriate responder (e.g., Inertia view or redirect)
 */
class MetricController extends Controller
{
    /**
     * List metrics (Inertia index view).
     */
    public function index()
    {
        return $this->execute(
            IndexMetricsUseCase::class,
            null,
            ResponderType::INERTIA,
            'company::metric/Index',
        );
    }

    /**
     * Render the create metric form (Inertia create view).
     */
    public function create()
    {
        return $this->execute(
            CreateMetricUseCase::class,
            null,
            ResponderType::INERTIA,
            'company::metric/Create',
        );
    }

    /**
     * Create a metric using validated input mapped into a Save DTO.
     *
     * @param StoreMetricRequest $request Validated creation payload.
     * @return mixed
     * @throws ReflectionException
     */
    public function store(StoreMetricRequest $request)
    {
        return $this->execute(
            SaveMetricUseCase::class,
            SaveMetricDTO::fromArray($request->validated()),
        );
    }

    /**
     * Show a single metric (Inertia show view).
     *
     * @param Metric $metric Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function show(Metric $metric)
    {
        return $this->execute(
            ShowMetricUseCase::class,
            ShowMetricDTO::fromModel($metric, true),
            ResponderType::INERTIA,
            'company::metric/Show',
        );
    }

    /**
     * Render the edit form for the given metric (Inertia edit view).
     *
     * @param Metric $metric Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function edit(Metric $metric)
    {
        return $this->execute(
            EditMetricUseCase::class,
            EditMetricDTO::fromModel($metric, true),
            ResponderType::INERTIA,
            'company::metric/Edit'
        );
    }

    /**
     * Update a metric using validated input and the bound target model.
     *
     * The DTO is built from request data, then linked to the target model
     * to enable update semantics inside the use case.
     *
     * @param UpdateMetricRequest $request Validated update payload.
     * @param Metric $metric Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function update(UpdateMetricRequest $request, Metric $metric)
    {
        return $this->execute(
            SaveMetricUseCase::class,
            SaveMetricDTO::fromArray($request->validated())->setModel($metric)
        );
    }

    /**
     * Delete a metric using confirmation input and redirect to index.
     *
     * Uses a redirect responder to return the user to the listing route.
     *
     * @param DestroyMetricRequest $request Validated deletion payload.
     * @param Metric $metric Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function destroy(DestroyMetricRequest $request, Metric $metric)
    {
        return $this->execute(
            DestroyMetricUseCase::class,
            DestroyMetricDTO::fromArray($request->validated())->setModel($metric),
            ResponderType::REDIRECT_TO_ROUTE,
            null,
            'metric.index'
        );
    }
}
