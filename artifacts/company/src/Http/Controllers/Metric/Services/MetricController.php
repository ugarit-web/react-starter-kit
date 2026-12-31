<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Metric\Services;

use ReflectionException;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\DTOs\Metric\Services\SaveMetricDTO;
use Ugarit\Artifacts\Company\Http\Requests\Metric\Services\StoreMetricRequest;
use Ugarit\Artifacts\Company\Http\Requests\Metric\Services\UpdateMetricRequest;
use Ugarit\Artifacts\Company\Models\Metric\Metric;
use Ugarit\Artifacts\Company\Services\Metric\Services\SaveMetricServices;

/**
 * Handles HTTP endpoints for Metric service operations.
 *
 * Architectural role (Thin Controller):
 * - Uses FormRequests as the validation boundary.
 * - Maps validated payloads into DTOs as the application boundary.
 * - Delegates execution to the Service layer (orchestrator).
 *
 * Notes:
 * - This controller targets service-level flows (Metric + translations orchestration).
 * - Read-only endpoints (index/show/create/edit) can later delegate to dedicated UseCases.
 */
class MetricController extends Controller
{
    /**
     * List Metrics.
     *
     * Intended flow (future):
     * - Delegate to IndexMetricsUseCase (read-only).
     * - Return a ResourceCollection projection for the UI/API.
     *
     * @return void
     */
    public function index()
    {
        // Intentionally left blank (future implementation).
        // Expected output: MetricCollection or similar resource projection.
    }

    /**
     * Prepare the "create Metric" view/workflow.
     *
     * Intended flow (future):
     * - Delegate to CreateMetricsUseCase (no persistence).
     * - Return defaults/options for UI (if needed).
     *
     * @return void
     */
    public function create()
    {
        // Intentionally left blank (future implementation).
        // Expected output: create form payload / defaults / options.
    }

    /**
     * Persist a new Metric via the Service layer.
     *
     * Flow:
     * StoreMetricRequest (validated input boundary) →
     * SaveMetricDTO (DTO boundary) →
     * SaveMetricServices (orchestrator, transactional) →
     * typed response.
     *
     * @param StoreMetricRequest $request Validated creation payload.
     * @return mixed
     * @throws ReflectionException
     */
    public function store(StoreMetricRequest $request)
    {
        return $this->execute(
            SaveMetricServices::class,
            SaveMetricDTO::fromArray($request->validated()),
        );
    }

    /**
     * Show Metric details.
     *
     * Intended flow (future):
     * - Resolve Metric via route-model binding.
     * - Delegate to ShowMetricUseCase (read-only).
     * - Return MetricDetailsResource for UI rendering.
     *
     * @param Metric $metric Target model resolved via route-model binding.
     * @return void
     */
    public function show(Metric $metric)
    {
        // Intentionally left blank (future implementation).
        // Expected output: MetricDetailsResource.
    }

    /**
     * Prepare the "edit Metric" view/workflow.
     *
     * Intended flow (future):
     * - Resolve Metric via route-model binding.
     * - Delegate to EditMetricsUseCase (read-only).
     * - Return MetricDetailsResource (including translations) for UI.
     *
     * @param Metric $metric Target model resolved via route-model binding.
     * @return void
     */
    public function edit(Metric $metric)
    {
        // Intentionally left blank (future implementation).
        // Expected output: edit form payload (details + translations).
    }

    /**
     * Update an existing Metric via the Service layer.
     *
     * The DTO is built from validated input and then bound to the target model
     * to enforce update semantics inside the service orchestration.
     *
     * Flow:
     * UpdateMetricRequest (validated input boundary) →
     * SaveMetricDTO (DTO boundary) + setModel($metric) →
     * SaveMetricServices →
     * typed response.
     *
     * @param UpdateMetricRequest $request Validated update payload.
     * @param Metric $metric Target model resolved via route-model binding.
     * @return mixed
     * @throws ReflectionException
     */
    public function update(UpdateMetricRequest $request, Metric $metric)
    {
        return $this->execute(
            SaveMetricServices::class,
            SaveMetricDTO::fromArray($request->validated())->setModel($metric)
        );
    }

    /**
     * Delete an existing Metric.
     *
     * Intended flow (future):
     * - Use a dedicated FormRequest as validation boundary (e.g., DestroyMetricRequest)
     *   to support confirmation rules (name_confirmation) if needed.
     * - Delegate to DestroyMetricUseCase (or a Service if cascading deletion is required).
     * - Return typed response with proper result enum.
     *
     * TODO:
     * - Fix method signature to type-hint a FormRequest instead of a raw $request parameter.
     *
     * @param Metric $metric Target model resolved via route-model binding.
     * @return void
     */
    public function destroy(Metric $metric)
    {
        // Intentionally left blank (future implementation).
        // Expected output: typed response from DestroyMetricUseCase/Service.
    }
}
