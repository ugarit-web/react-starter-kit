<?php

namespace Ugarit\Artifacts\Authentication\Http\Controllers\Credential\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\CreateCredentialCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\DestroyCredentialCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\EditCredentialCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\IndexCredentialsCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\SaveCredentialCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\ShowCredentialCapability;
use Ugarit\Artifacts\Authentication\Http\Requests\Credential\Capabilities\DestroyCredentialRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\Credential\Capabilities\StoreCredentialRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\Credential\Capabilities\UpdateCredentialRequest;
use Ugarit\Artifacts\Authentication\Http\Resources\Credential\CredentialResource;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\DestroyCredentialParcel;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\EditCredentialParcel;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\IndexCredentialParcel;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\SaveCredentialParcel;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\ShowCredentialParcel;

/**
 * Handles the HTTP endpoints of the Credential capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class CredentialController extends Controller
{
    /**
     * List credentials, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexCredentialsCapability::class, IndexCredentialParcel::fromQuery($request->query()), 'authentication::credential/Index', CredentialResource::class);
    }

    /**
     * Render the create credential form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateCredentialCapability::class, null, 'authentication::credential/Create');
    }

    /**
     * Create a credential.
     *
     * @param  StoreCredentialRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreCredentialRequest $request)
    {
        return $this->back(SaveCredentialCapability::class, SaveCredentialParcel::fromArray($request->validated()), CredentialResource::class);
    }

    /**
     * Show a credential.
     *
     * @param  Credential  $credential  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Credential $credential)
    {
        return $this->page(ShowCredentialCapability::class, ShowCredentialParcel::fromModel($credential, true), 'authentication::credential/Show', CredentialResource::class);
    }

    /**
     * Render the edit form of a credential.
     *
     * @param  Credential  $credential  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Credential $credential)
    {
        return $this->page(EditCredentialCapability::class, EditCredentialParcel::fromModel($credential, true), 'authentication::credential/Edit', CredentialResource::class);
    }

    /**
     * Update a credential.
     *
     * @param  UpdateCredentialRequest  $request  Validated update payload.
     * @param  Credential  $credential  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateCredentialRequest $request, Credential $credential)
    {
        return $this->back(SaveCredentialCapability::class, SaveCredentialParcel::fromArray($request->validated())->setModel($credential), CredentialResource::class);
    }

    /**
     * Delete a credential, then go to the index (back when it fails).
     *
     * @param  DestroyCredentialRequest  $request  Validated deletion payload.
     * @param  Credential  $credential  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyCredentialRequest $request, Credential $credential)
    {
        return $this->toRoute(
            DestroyCredentialCapability::class,
            DestroyCredentialParcel::fromArray([...$request->validated(), 'id' => $credential->id])->setModel($credential),
            'credential.index'
        );
    }
}
