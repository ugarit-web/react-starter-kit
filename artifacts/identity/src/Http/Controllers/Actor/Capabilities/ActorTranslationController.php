<?php

namespace Ugarit\Artifacts\Identity\Http\Controllers\Actor\Capabilities;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\DestroyActorTranslationCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\SaveActorTranslationCapability;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\Translation\DestroyActorTranslationRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\Translation\StoreActorTranslationRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\Translation\UpdateActorTranslationRequest;
use Ugarit\Artifacts\Identity\Http\Resources\Actor\Translation\ActorTranslationResource;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Models\ActorTranslation;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\DestroyActorTranslationParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\SaveActorTranslationParcel;

/**
 * Handles the HTTP endpoints of the Actor translations, nested under their actor.
 */
class ActorTranslationController extends Controller
{
    /**
     * Create the translation of a actor for one locale.
     *
     * @param  StoreActorTranslationRequest  $request  Validated creation payload.
     * @param  Actor  $actor  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreActorTranslationRequest $request, Actor $actor)
    {
        return $this->back(
            SaveActorTranslationCapability::class,
            SaveActorTranslationParcel::fromArray([...$request->validated(), 'actor_id' => $actor->id]),
            ActorTranslationResource::class,
        );
    }

    /**
     * Update a translation of a actor.
     *
     * @param  UpdateActorTranslationRequest  $request  Validated update payload.
     * @param  Actor  $actor  Resolved via route-model binding.
     * @param  ActorTranslation  $actorTranslation  Resolved through the actor (404 for another actor's).
     * @return mixed
     */
    public function update(UpdateActorTranslationRequest $request, Actor $actor, ActorTranslation $actorTranslation)
    {
        return $this->back(
            SaveActorTranslationCapability::class,
            SaveActorTranslationParcel::fromArray($request->validated())->setModel($actorTranslation),
            ActorTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a actor.
     *
     * @param  DestroyActorTranslationRequest  $request  Validated deletion payload.
     * @param  Actor  $actor  Resolved via route-model binding.
     * @param  ActorTranslation  $actorTranslation  Resolved through the actor (404 for another actor's).
     * @return mixed
     */
    public function destroy(DestroyActorTranslationRequest $request, Actor $actor, ActorTranslation $actorTranslation)
    {
        return $this->back(
            DestroyActorTranslationCapability::class,
            DestroyActorTranslationParcel::fromArray(['actor_id' => $actor->id])->setModel($actorTranslation),
        );
    }
}
