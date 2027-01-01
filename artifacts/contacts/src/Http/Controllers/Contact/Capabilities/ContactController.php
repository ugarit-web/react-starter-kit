<?php

namespace Ugarit\Artifacts\Contacts\Http\Controllers\Contact\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\CreateContactCapability;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\DestroyContactCapability;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\EditContactCapability;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\IndexContactsCapability;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\SaveContactCapability;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\ShowContactCapability;
use Ugarit\Artifacts\Contacts\Http\Requests\Contact\Capabilities\DestroyContactRequest;
use Ugarit\Artifacts\Contacts\Http\Requests\Contact\Capabilities\StoreContactRequest;
use Ugarit\Artifacts\Contacts\Http\Requests\Contact\Capabilities\UpdateContactRequest;
use Ugarit\Artifacts\Contacts\Http\Resources\Contact\ContactResource;
use Ugarit\Artifacts\Contacts\Models\Contact;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\DestroyContactParcel;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\EditContactParcel;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\IndexContactParcel;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\SaveContactParcel;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\ShowContactParcel;

/**
 * Handles the HTTP endpoints of the Contact capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ContactController extends Controller
{
    /**
     * List contacts, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexContactsCapability::class, IndexContactParcel::fromQuery($request->query()), 'contacts::contact/Index', ContactResource::class);
    }

    /**
     * Render the create contact form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateContactCapability::class, null, 'contacts::contact/Create');
    }

    /**
     * Create a contact.
     *
     * @param  StoreContactRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreContactRequest $request)
    {
        return $this->back(SaveContactCapability::class, SaveContactParcel::fromArray($request->validated()), ContactResource::class);
    }

    /**
     * Show a contact.
     *
     * @param  Contact  $contact  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Contact $contact)
    {
        return $this->page(ShowContactCapability::class, ShowContactParcel::fromModel($contact, true), 'contacts::contact/Show', ContactResource::class);
    }

    /**
     * Render the edit form of a contact.
     *
     * @param  Contact  $contact  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Contact $contact)
    {
        return $this->page(EditContactCapability::class, EditContactParcel::fromModel($contact, true), 'contacts::contact/Edit', ContactResource::class);
    }

    /**
     * Update a contact.
     *
     * @param  UpdateContactRequest  $request  Validated update payload.
     * @param  Contact  $contact  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        return $this->back(SaveContactCapability::class, SaveContactParcel::fromArray($request->validated())->setModel($contact), ContactResource::class);
    }

    /**
     * Delete a contact, then go to the index (back when it fails).
     *
     * @param  DestroyContactRequest  $request  Validated deletion payload.
     * @param  Contact  $contact  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyContactRequest $request, Contact $contact)
    {
        return $this->toRoute(
            DestroyContactCapability::class,
            DestroyContactParcel::fromArray([...$request->validated(), 'id' => $contact->id])->setModel($contact),
            'contact.index'
        );
    }
}
