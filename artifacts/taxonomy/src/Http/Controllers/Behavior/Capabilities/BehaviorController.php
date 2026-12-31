<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Behavior\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\CreateBehaviorCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\DestroyBehaviorCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\EditBehaviorCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\IndexBehaviorsCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\SaveBehaviorCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\ShowBehaviorCapability;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Behavior\Capabilities\DestroyBehaviorRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Behavior\Capabilities\StoreBehaviorRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Behavior\Capabilities\UpdateBehaviorRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Behavior\BehaviorResource;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\DestroyBehaviorParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\EditBehaviorParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\IndexBehaviorParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\SaveBehaviorParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\ShowBehaviorParcel;

/**
 * Handles the HTTP endpoints of the Behavior capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class BehaviorController extends Controller
{
    /**
     * List behaviors, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexBehaviorsCapability::class, IndexBehaviorParcel::fromQuery($request->query()), 'taxonomy::behavior/Index', BehaviorResource::class);
    }

    /**
     * Render the create behavior form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateBehaviorCapability::class, null, 'taxonomy::behavior/Create');
    }

    /**
     * Create a behavior.
     *
     * @param  StoreBehaviorRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreBehaviorRequest $request)
    {
        return $this->back(SaveBehaviorCapability::class, SaveBehaviorParcel::fromArray($request->validated()), BehaviorResource::class);
    }

    /**
     * Show a behavior.
     *
     * @param  Behavior  $behavior  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Behavior $behavior)
    {
        return $this->page(ShowBehaviorCapability::class, ShowBehaviorParcel::fromModel($behavior, true), 'taxonomy::behavior/Show', BehaviorResource::class);
    }

    /**
     * Render the edit form of a behavior.
     *
     * @param  Behavior  $behavior  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Behavior $behavior)
    {
        return $this->page(EditBehaviorCapability::class, EditBehaviorParcel::fromModel($behavior, true), 'taxonomy::behavior/Edit', BehaviorResource::class);
    }

    /**
     * Update a behavior.
     *
     * @param  UpdateBehaviorRequest  $request  Validated update payload.
     * @param  Behavior  $behavior  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateBehaviorRequest $request, Behavior $behavior)
    {
        return $this->back(SaveBehaviorCapability::class, SaveBehaviorParcel::fromArray($request->validated())->setModel($behavior), BehaviorResource::class);
    }

    /**
     * Delete a behavior, then go to the index (back when it fails).
     *
     * @param  DestroyBehaviorRequest  $request  Validated deletion payload.
     * @param  Behavior  $behavior  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyBehaviorRequest $request, Behavior $behavior)
    {
        return $this->toRoute(
            DestroyBehaviorCapability::class,
            DestroyBehaviorParcel::fromArray([...$request->validated(), 'id' => $behavior->id])->setModel($behavior),
            'behavior.index'
        );
    }
}
