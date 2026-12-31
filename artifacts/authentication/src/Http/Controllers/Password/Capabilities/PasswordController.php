<?php

namespace Ugarit\Artifacts\Authentication\Http\Controllers\Password\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authentication\Capabilities\Password\CreatePasswordCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Password\DestroyPasswordCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Password\EditPasswordCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Password\IndexPasswordsCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Password\SavePasswordCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Password\ShowPasswordCapability;
use Ugarit\Artifacts\Authentication\Http\Requests\Password\Capabilities\DestroyPasswordRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\Password\Capabilities\StorePasswordRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\Password\Capabilities\UpdatePasswordRequest;
use Ugarit\Artifacts\Authentication\Http\Resources\Password\PasswordResource;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\DestroyPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\EditPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\IndexPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\SavePasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\ShowPasswordParcel;

/**
 * Handles the HTTP endpoints of the Password capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class PasswordController extends Controller
{
    /**
     * List passwords, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexPasswordsCapability::class, IndexPasswordParcel::fromQuery($request->query()), 'authentication::password/Index', PasswordResource::class);
    }

    /**
     * Render the create password form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreatePasswordCapability::class, null, 'authentication::password/Create');
    }

    /**
     * Create a password.
     *
     * @param  StorePasswordRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StorePasswordRequest $request)
    {
        return $this->back(SavePasswordCapability::class, SavePasswordParcel::fromArray($request->validated()), PasswordResource::class);
    }

    /**
     * Show a password.
     *
     * @param  Password  $password  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Password $password)
    {
        return $this->page(ShowPasswordCapability::class, ShowPasswordParcel::fromModel($password, true), 'authentication::password/Show', PasswordResource::class);
    }

    /**
     * Render the edit form of a password.
     *
     * @param  Password  $password  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Password $password)
    {
        return $this->page(EditPasswordCapability::class, EditPasswordParcel::fromModel($password, true), 'authentication::password/Edit', PasswordResource::class);
    }

    /**
     * Update a password.
     *
     * @param  UpdatePasswordRequest  $request  Validated update payload.
     * @param  Password  $password  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdatePasswordRequest $request, Password $password)
    {
        return $this->back(SavePasswordCapability::class, SavePasswordParcel::fromArray($request->validated())->setModel($password), PasswordResource::class);
    }

    /**
     * Delete a password, then go to the index (back when it fails).
     *
     * @param  DestroyPasswordRequest  $request  Validated deletion payload.
     * @param  Password  $password  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyPasswordRequest $request, Password $password)
    {
        return $this->toRoute(
            DestroyPasswordCapability::class,
            DestroyPasswordParcel::fromArray([...$request->validated(), 'id' => $password->id])->setModel($password),
            'password.index'
        );
    }
}
