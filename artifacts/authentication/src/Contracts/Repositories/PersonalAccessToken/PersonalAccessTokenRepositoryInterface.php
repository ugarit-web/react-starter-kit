<?php

namespace Ugarit\Artifacts\Authentication\Contracts\Repositories\PersonalAccessToken;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;

/**
 * Repository contract of PersonalAccessToken, injected into its capabilities and bound to
 * PersonalAccessTokenRepository by convention.
 *
 * @extends ModelRepositoryInterface<PersonalAccessToken>
 */
interface PersonalAccessTokenRepositoryInterface extends ModelRepositoryInterface
{
    //
}
