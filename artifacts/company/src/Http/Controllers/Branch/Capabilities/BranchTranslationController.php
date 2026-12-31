<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Branch\Capabilities;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\Http\Resources\Branch\Translation\BranchTranslationResource;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\DestroyBranchTranslationCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\SaveBranchTranslationCapability;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\Translation\DestroyBranchTranslationRequest;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\Translation\StoreBranchTranslationRequest;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\Translation\UpdateBranchTranslationRequest;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Models\BranchTranslation;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation\DestroyBranchTranslationParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation\SaveBranchTranslationParcel;

/**
 * Handles HTTP endpoints for Branch translation capabilities (nested resource).
 */
class BranchTranslationController extends Controller
{
    /**
     * Create a translation scoped to the given Branch.
     *
     * @param StoreBranchTranslationRequest $request Validated creation payload.
     * @param Branch $branch Parent model resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreBranchTranslationRequest $request, Branch $branch)
    {
        return $this->back(
            SaveBranchTranslationCapability::class,
            SaveBranchTranslationParcel::fromArray(array_merge($request->validated(), [
                'branch_id' => $branch->id,
            ])),
            BranchTranslationResource::class,
        );
    }

    /**
     * Update an existing translation for the given Branch.
     *
     * @param UpdateBranchTranslationRequest $request Validated update payload.
     * @param Branch $branch Parent model resolved via route-model binding.
     * @param BranchTranslation $branchTranslation Target translation, resolved through the branch (404 for another branch's).
     * @return mixed
     */
    public function update(
        UpdateBranchTranslationRequest $request,
        Branch $branch,
        BranchTranslation $branchTranslation
    ) {
        return $this->back(
            SaveBranchTranslationCapability::class,
            SaveBranchTranslationParcel::fromArray($request->validated())->setModel($branchTranslation),
            BranchTranslationResource::class,
        );
    }

    /**
     * Delete a translation for the given Branch.
     *
     * @param DestroyBranchTranslationRequest $request Validated deletion payload.
     * @param Branch $branch Parent model resolved via route-model binding.
     * @param BranchTranslation $branchTranslation Target translation, resolved through the branch (404 for another branch's).
     * @return mixed
     */
    public function destroy(
        DestroyBranchTranslationRequest $request,
        Branch $branch,
        BranchTranslation $branchTranslation
    ) {
        return $this->back(
            DestroyBranchTranslationCapability::class,
            DestroyBranchTranslationParcel::fromArray(['branch_id' => $branch->id])->setModel($branchTranslation),
        );
    }
}
