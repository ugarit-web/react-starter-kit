<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Department\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\Capabilities\Department\CreateDepartmentCapability;
use Ugarit\Artifacts\Company\Capabilities\Department\DestroyDepartmentCapability;
use Ugarit\Artifacts\Company\Capabilities\Department\EditDepartmentCapability;
use Ugarit\Artifacts\Company\Capabilities\Department\IndexDepartmentsCapability;
use Ugarit\Artifacts\Company\Capabilities\Department\SaveDepartmentCapability;
use Ugarit\Artifacts\Company\Capabilities\Department\ShowDepartmentCapability;
use Ugarit\Artifacts\Company\Http\Requests\Department\Capabilities\DestroyDepartmentRequest;
use Ugarit\Artifacts\Company\Http\Requests\Department\Capabilities\StoreDepartmentRequest;
use Ugarit\Artifacts\Company\Http\Requests\Department\Capabilities\UpdateDepartmentRequest;
use Ugarit\Artifacts\Company\Http\Resources\Department\DepartmentResource;
use Ugarit\Artifacts\Company\Models\Department;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\DestroyDepartmentParcel;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\EditDepartmentParcel;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\IndexDepartmentParcel;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\SaveDepartmentParcel;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\ShowDepartmentParcel;

/**
 * Handles the HTTP endpoints of the Department capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class DepartmentController extends Controller
{
    /**
     * List departments, filtered (?branch_id=, ?active=), searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexDepartmentsCapability::class, IndexDepartmentParcel::fromQuery($request->query()), 'company::department/Index', DepartmentResource::class);
    }

    /**
     * Render the create department form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateDepartmentCapability::class, null, 'company::department/Create');
    }

    /**
     * Create a department under the branch given in the input.
     *
     * @param  StoreDepartmentRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreDepartmentRequest $request)
    {
        return $this->back(SaveDepartmentCapability::class, SaveDepartmentParcel::fromArray($request->validated()), DepartmentResource::class);
    }

    /**
     * Show a department with its branch.
     *
     * @param  Department  $department  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Department $department)
    {
        return $this->page(ShowDepartmentCapability::class, ShowDepartmentParcel::fromModel($department, true), 'company::department/Show', DepartmentResource::class);
    }

    /**
     * Render the edit form of a department.
     *
     * @param  Department  $department  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Department $department)
    {
        return $this->page(EditDepartmentCapability::class, EditDepartmentParcel::fromModel($department, true), 'company::department/Edit', DepartmentResource::class);
    }

    /**
     * Update a department.
     *
     * @param  UpdateDepartmentRequest  $request  Validated update payload.
     * @param  Department  $department  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        return $this->back(SaveDepartmentCapability::class, SaveDepartmentParcel::fromArray($request->validated())->setModel($department), DepartmentResource::class);
    }

    /**
     * Delete a department, then go to the index (back when it fails).
     *
     * @param  DestroyDepartmentRequest  $request  Validated deletion payload.
     * @param  Department  $department  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyDepartmentRequest $request, Department $department)
    {
        return $this->toRoute(
            DestroyDepartmentCapability::class,
            DestroyDepartmentParcel::fromArray([...$request->validated(), 'id' => $department->id])->setModel($department),
            'department.index'
        );
    }
}
