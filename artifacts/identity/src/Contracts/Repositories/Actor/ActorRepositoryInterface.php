<?php

namespace Ugarit\Artifacts\Identity\Contracts\Repositories\Actor;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;

use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\SaveActorParcel;

/**
 * Repository contract of Actor, injected into its capabilities and bound to
 * ActorRepository by convention.
 *
 * @extends ModelRepositoryInterface<Actor>
 */
interface ActorRepositoryInterface extends ModelRepositoryInterface
{
    //
}
