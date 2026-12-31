<?php

namespace Ugarit\Artifacts\Identity\Http\Controllers\Actor\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Identity\Capabilities\Actor\CreateActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\DestroyActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\EditActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\IndexActorsCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\SaveActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\ShowActorCapability;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\DestroyActorRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\StoreActorRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\UpdateActorRequest;
use Ugarit\Artifacts\Identity\Http\Resources\Actor\ActorResource;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\DestroyActorParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\EditActorParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\IndexActorParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\SaveActorParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\ShowActorParcel;

/**
 * Handles the HTTP endpoints of the Actor capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ActorController extends Controller
{
    /**
     * List actors, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexActorsCapability::class, IndexActorParcel::fromQuery($request->query()), 'identity::actor/Index', ActorResource::class);
    }

    /**
     * Render the create actor form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateActorCapability::class, null, 'identity::actor/Create');
    }

    /**
     * Create a actor.
     *
     * @param  StoreActorRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreActorRequest $request)
    {
        return $this->back(SaveActorCapability::class, SaveActorParcel::fromArray($request->validated()), ActorResource::class);
    }

    /**
     * Show a actor.
     *
     * @param  Actor  $actor  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Actor $actor)
    {
        return $this->page(ShowActorCapability::class, ShowActorParcel::fromModel($actor, true), 'identity::actor/Show', ActorResource::class);
    }

    /**
     * Render the edit form of a actor.
     *
     * @param  Actor  $actor  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Actor $actor)
    {
        return $this->page(EditActorCapability::class, EditActorParcel::fromModel($actor, true), 'identity::actor/Edit', ActorResource::class);
    }

    /**
     * Update a actor.
     *
     * @param  UpdateActorRequest  $request  Validated update payload.
     * @param  Actor  $actor  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateActorRequest $request, Actor $actor)
    {
        return $this->back(SaveActorCapability::class, SaveActorParcel::fromArray($request->validated())->setModel($actor), ActorResource::class);
    }

    /**
     * Delete a actor, then go to the index (back when it fails).
     *
     * @param  DestroyActorRequest  $request  Validated deletion payload.
     * @param  Actor  $actor  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyActorRequest $request, Actor $actor)
    {
        return $this->toRoute(
            DestroyActorCapability::class,
            DestroyActorParcel::fromArray([...$request->validated(), 'id' => $actor->id])->setModel($actor),
            'actor.index'
        );
    }
}
