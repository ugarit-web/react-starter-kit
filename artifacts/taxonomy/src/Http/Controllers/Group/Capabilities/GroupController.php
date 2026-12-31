<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Group\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\CreateGroupCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\DestroyGroupCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\EditGroupCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\IndexGroupsCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\SaveGroupCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\ShowGroupCapability;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\DestroyGroupRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\StoreGroupRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\UpdateGroupRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Group\GroupResource;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\DestroyGroupParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\EditGroupParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\IndexGroupParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\SaveGroupParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\ShowGroupParcel;

/**
 * Handles the HTTP endpoints of the Group capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class GroupController extends Controller
{
    /**
     * List groups, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexGroupsCapability::class, IndexGroupParcel::fromQuery($request->query()), 'taxonomy::group/Index', GroupResource::class);
    }

    /**
     * Render the create group form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateGroupCapability::class, null, 'taxonomy::group/Create');
    }

    /**
     * Create a group.
     *
     * @param  StoreGroupRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreGroupRequest $request)
    {
        return $this->back(SaveGroupCapability::class, SaveGroupParcel::fromArray($request->validated()), GroupResource::class);
    }

    /**
     * Show a group.
     *
     * @param  Group  $group  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Group $group)
    {
        return $this->page(ShowGroupCapability::class, ShowGroupParcel::fromModel($group, true), 'taxonomy::group/Show', GroupResource::class);
    }

    /**
     * Render the edit form of a group.
     *
     * @param  Group  $group  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Group $group)
    {
        return $this->page(EditGroupCapability::class, EditGroupParcel::fromModel($group, true), 'taxonomy::group/Edit', GroupResource::class);
    }

    /**
     * Update a group.
     *
     * @param  UpdateGroupRequest  $request  Validated update payload.
     * @param  Group  $group  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateGroupRequest $request, Group $group)
    {
        return $this->back(SaveGroupCapability::class, SaveGroupParcel::fromArray($request->validated())->setModel($group), GroupResource::class);
    }

    /**
     * Delete a group, then go to the index (back when it fails).
     *
     * @param  DestroyGroupRequest  $request  Validated deletion payload.
     * @param  Group  $group  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyGroupRequest $request, Group $group)
    {
        return $this->toRoute(
            DestroyGroupCapability::class,
            DestroyGroupParcel::fromArray([...$request->validated(), 'id' => $group->id])->setModel($group),
            'group.index'
        );
    }
}
