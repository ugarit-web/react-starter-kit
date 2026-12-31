<?php

namespace Ugarit\Artifacts\Authentication\Http\Controllers\LoginAudit\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\CreateLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\DestroyLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\EditLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\IndexLoginAuditsCapability;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\SaveLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\ShowLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Http\Requests\LoginAudit\Capabilities\DestroyLoginAuditRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\LoginAudit\Capabilities\StoreLoginAuditRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\LoginAudit\Capabilities\UpdateLoginAuditRequest;
use Ugarit\Artifacts\Authentication\Http\Resources\LoginAudit\LoginAuditResource;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\DestroyLoginAuditParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\EditLoginAuditParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\IndexLoginAuditParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\ShowLoginAuditParcel;

/**
 * Handles the HTTP endpoints of the LoginAudit capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class LoginAuditController extends Controller
{
    /**
     * List login audits, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexLoginAuditsCapability::class, IndexLoginAuditParcel::fromQuery($request->query()), 'authentication::login-audit/Index', LoginAuditResource::class);
    }

    /**
     * Render the create login audit form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateLoginAuditCapability::class, null, 'authentication::login-audit/Create');
    }

    /**
     * Create a login audit.
     *
     * @param  StoreLoginAuditRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreLoginAuditRequest $request)
    {
        return $this->back(SaveLoginAuditCapability::class, SaveLoginAuditParcel::fromArray($request->validated()), LoginAuditResource::class);
    }

    /**
     * Show a login audit.
     *
     * @param  LoginAudit  $loginAudit  Resolved via route-model binding.
     * @return mixed
     */
    public function show(LoginAudit $loginAudit)
    {
        return $this->page(ShowLoginAuditCapability::class, ShowLoginAuditParcel::fromModel($loginAudit, true), 'authentication::login-audit/Show', LoginAuditResource::class);
    }

    /**
     * Render the edit form of a login audit.
     *
     * @param  LoginAudit  $loginAudit  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(LoginAudit $loginAudit)
    {
        return $this->page(EditLoginAuditCapability::class, EditLoginAuditParcel::fromModel($loginAudit, true), 'authentication::login-audit/Edit', LoginAuditResource::class);
    }

    /**
     * Update a login audit.
     *
     * @param  UpdateLoginAuditRequest  $request  Validated update payload.
     * @param  LoginAudit  $loginAudit  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateLoginAuditRequest $request, LoginAudit $loginAudit)
    {
        return $this->back(SaveLoginAuditCapability::class, SaveLoginAuditParcel::fromArray($request->validated())->setModel($loginAudit), LoginAuditResource::class);
    }

    /**
     * Delete a login audit, then go to the index (back when it fails).
     *
     * @param  DestroyLoginAuditRequest  $request  Validated deletion payload.
     * @param  LoginAudit  $loginAudit  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyLoginAuditRequest $request, LoginAudit $loginAudit)
    {
        return $this->toRoute(
            DestroyLoginAuditCapability::class,
            DestroyLoginAuditParcel::fromArray([...$request->validated(), 'id' => $loginAudit->id])->setModel($loginAudit),
            'login-audit.index'
        );
    }
}
