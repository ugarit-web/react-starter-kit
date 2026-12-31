<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Http\Controllers\Actor\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Identity\Features\Actor\SaveActorFeature;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Features\StoreActorRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Actor\Features\UpdateActorRequest;
use Ugarit\Artifacts\Identity\Http\Resources\Actor\ActorResource;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Parcels\Actor\Features\SaveActorParcel;

/**
 * Handles the HTTP endpoints of the Actor features: saving a actor with its translations.
 */
class ActorController extends Controller
{
    /**
     * Create a actor with its translations.
     *
     * @param  StoreActorRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreActorRequest $request)
    {
        return $this->back(SaveActorFeature::class, SaveActorParcel::fromArray($request->validated()), ActorResource::class);
    }

    /**
     * Update a actor and its translations.
     *
     * @param  UpdateActorRequest  $request  Validated update payload.
     * @param  Actor  $actor  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateActorRequest $request, Actor $actor)
    {
        return $this->back(SaveActorFeature::class, SaveActorParcel::fromArray($request->validated())->setModel($actor), ActorResource::class);
    }
}
