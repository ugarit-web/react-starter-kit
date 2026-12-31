<?php

namespace Ugarit\Artifacts\Authentication\Http\Controllers\PersonalAccessToken\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\CreatePersonalAccessTokenCapability;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\DestroyPersonalAccessTokenCapability;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\EditPersonalAccessTokenCapability;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\IndexPersonalAccessTokensCapability;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\SavePersonalAccessTokenCapability;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\ShowPersonalAccessTokenCapability;
use Ugarit\Artifacts\Authentication\Http\Requests\PersonalAccessToken\Capabilities\DestroyPersonalAccessTokenRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\PersonalAccessToken\Capabilities\StorePersonalAccessTokenRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\PersonalAccessToken\Capabilities\UpdatePersonalAccessTokenRequest;
use Ugarit\Artifacts\Authentication\Http\Resources\PersonalAccessToken\PersonalAccessTokenResource;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\DestroyPersonalAccessTokenParcel;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\EditPersonalAccessTokenParcel;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\IndexPersonalAccessTokenParcel;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\SavePersonalAccessTokenParcel;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\ShowPersonalAccessTokenParcel;

/**
 * Handles the HTTP endpoints of the PersonalAccessToken capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class PersonalAccessTokenController extends Controller
{
    /**
     * List personal access tokens, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexPersonalAccessTokensCapability::class, IndexPersonalAccessTokenParcel::fromQuery($request->query()), 'authentication::personal-access-token/Index', PersonalAccessTokenResource::class);
    }

    /**
     * Render the create personal access token form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreatePersonalAccessTokenCapability::class, null, 'authentication::personal-access-token/Create');
    }

    /**
     * Create a personal access token.
     *
     * @param  StorePersonalAccessTokenRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StorePersonalAccessTokenRequest $request)
    {
        return $this->back(SavePersonalAccessTokenCapability::class, SavePersonalAccessTokenParcel::fromArray($request->validated()), PersonalAccessTokenResource::class);
    }

    /**
     * Show a personal access token.
     *
     * @param  PersonalAccessToken  $personalAccessToken  Resolved via route-model binding.
     * @return mixed
     */
    public function show(PersonalAccessToken $personalAccessToken)
    {
        return $this->page(ShowPersonalAccessTokenCapability::class, ShowPersonalAccessTokenParcel::fromModel($personalAccessToken, true), 'authentication::personal-access-token/Show', PersonalAccessTokenResource::class);
    }

    /**
     * Render the edit form of a personal access token.
     *
     * @param  PersonalAccessToken  $personalAccessToken  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(PersonalAccessToken $personalAccessToken)
    {
        return $this->page(EditPersonalAccessTokenCapability::class, EditPersonalAccessTokenParcel::fromModel($personalAccessToken, true), 'authentication::personal-access-token/Edit', PersonalAccessTokenResource::class);
    }

    /**
     * Update a personal access token.
     *
     * @param  UpdatePersonalAccessTokenRequest  $request  Validated update payload.
     * @param  PersonalAccessToken  $personalAccessToken  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdatePersonalAccessTokenRequest $request, PersonalAccessToken $personalAccessToken)
    {
        return $this->back(SavePersonalAccessTokenCapability::class, SavePersonalAccessTokenParcel::fromArray($request->validated())->setModel($personalAccessToken), PersonalAccessTokenResource::class);
    }

    /**
     * Delete a personal access token, then go to the index (back when it fails).
     *
     * @param  DestroyPersonalAccessTokenRequest  $request  Validated deletion payload.
     * @param  PersonalAccessToken  $personalAccessToken  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyPersonalAccessTokenRequest $request, PersonalAccessToken $personalAccessToken)
    {
        return $this->toRoute(
            DestroyPersonalAccessTokenCapability::class,
            DestroyPersonalAccessTokenParcel::fromArray([...$request->validated(), 'id' => $personalAccessToken->id])->setModel($personalAccessToken),
            'personal-access-token.index'
        );
    }
}
