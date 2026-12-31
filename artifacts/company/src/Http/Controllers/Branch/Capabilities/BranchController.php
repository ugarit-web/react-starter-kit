<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Branch\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\Capabilities\Branch\CreateBranchCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\DestroyBranchCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\EditBranchCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\IndexBranchesCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\SaveBranchCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\ShowBranchCapability;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\DestroyBranchRequest;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\StoreBranchRequest;
use Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\UpdateBranchRequest;
use Ugarit\Artifacts\Company\Http\Resources\Branch\BranchDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Branch\BranchResource;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\DestroyBranchParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\EditBranchParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\IndexBranchParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\SaveBranchParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\ShowBranchParcel;

/**
 * Handles HTTP endpoints for atomic Branch capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class BranchController extends Controller
{
    /**
     * List branches (Inertia index view), filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexBranchesCapability::class, IndexBranchParcel::fromQuery($request->query()), 'company::branch/Index', BranchResource::class);
    }

    /**
     * Render the create branch form (Inertia create view).
     */
    public function create()
    {
        return $this->page(CreateBranchCapability::class, null, 'company::branch/Create');
    }

    /**
     * Create a branch using validated input mapped into a Save Parcel.
     *
     * @param StoreBranchRequest $request Validated creation payload.
     * @return mixed
     */
    public function store(StoreBranchRequest $request)
    {
        return $this->back(SaveBranchCapability::class, SaveBranchParcel::fromArray($request->validated()), BranchResource::class);
    }

    /**
     * Show a single branch (Inertia show view).
     *
     * @param Branch $branch Target model resolved via route-model binding.
     * @return mixed
     */
    public function show(Branch $branch)
    {
        return $this->page(ShowBranchCapability::class, ShowBranchParcel::fromModel($branch, true), 'company::branch/Show', BranchDetailsResource::class);
    }

    /**
     * Render the edit form for the given branch (Inertia edit view).
     *
     * @param Branch $branch Target model resolved via route-model binding.
     * @return mixed
     */
    public function edit(Branch $branch)
    {
        return $this->page(EditBranchCapability::class, EditBranchParcel::fromModel($branch, true), 'company::branch/Edit', BranchDetailsResource::class);
    }

    /**
     * Update a branch using validated input and the bound target model.
     *
     * @param UpdateBranchRequest $request Validated update payload.
     * @param Branch $branch Target model resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateBranchRequest $request, Branch $branch)
    {
        return $this->back(
            SaveBranchCapability::class,
            SaveBranchParcel::fromArray($request->validated())->setModel($branch),
            BranchResource::class
        );
    }

    /**
     * Delete a branch using confirmation input, then go to the index (back when it fails).
     *
     * @param DestroyBranchRequest $request Validated deletion payload.
     * @param Branch $branch Target model resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyBranchRequest $request, Branch $branch)
    {
        return $this->toRoute(
            DestroyBranchCapability::class,
            DestroyBranchParcel::fromArray([...$request->validated(), 'id' => $branch->id])->setModel($branch),
            'branch.index'
        );
    }
}
