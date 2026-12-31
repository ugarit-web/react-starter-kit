<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Branch\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\Features\Branch\SaveBranchFeature;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Features\StoreBranchRequest;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Features\UpdateBranchRequest;
use Ugarit\Artifacts\Company\Http\Resources\Branch\BranchDetailsResource;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Parcels\Branch\Features\SaveBranchParcel;

/**
 * Handles HTTP endpoints for Branch feature orchestration workflows.
 */
class BranchController extends Controller
{
    /**
     * Persist a new Branch entity and synchronize its translations via SaveBranchFeature.
     *
     * @param StoreBranchRequest $request Validated creation payload.
     * @return mixed
     */
    public function store(StoreBranchRequest $request)
    {
        return $this->back(
            SaveBranchFeature::class,
            SaveBranchParcel::fromArray($request->validated()),
            BranchDetailsResource::class
        );
    }

    /**
     * Update an existing Branch entity and synchronize its translations via SaveBranchFeature.
     *
     * @param UpdateBranchRequest $request Validated update payload.
     * @param Branch $branch Target model resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateBranchRequest $request, Branch $branch)
    {
        return $this->back(
            SaveBranchFeature::class,
            SaveBranchParcel::fromArray($request->validated())->setModel($branch),
            BranchDetailsResource::class
        );
    }
}
