<?php

namespace Ugarit\Artifacts\Authentication\Contracts\Repositories\Credential;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\Credential;

/**
 * Repository contract of Credential, injected into its capabilities and bound to
 * CredentialRepository by convention.
 *
 * @extends ModelRepositoryInterface<Credential>
 */
interface CredentialRepositoryInterface extends ModelRepositoryInterface
{
    //
}
