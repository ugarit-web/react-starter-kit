<?php

namespace Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Repository contract of Artifact, injected into its capabilities and bound to
 * ArtifactRepository by convention.
 *
 * @extends ModelRepositoryInterface<Artifact>
 */
interface ArtifactRepositoryInterface extends ModelRepositoryInterface
{
    //
}
