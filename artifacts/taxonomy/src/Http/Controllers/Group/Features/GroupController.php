<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Group\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Features\Group\SaveGroupFeature;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Features\StoreGroupRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Features\UpdateGroupRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Group\GroupResource;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Features\SaveGroupParcel;

/**
 * Handles the HTTP endpoints of the Group features: saving a group with its translations.
 */
class GroupController extends Controller
{
    /**
     * Create a group with its translations.
     *
     * @param  StoreGroupRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreGroupRequest $request)
    {
        return $this->back(SaveGroupFeature::class, SaveGroupParcel::fromArray($request->validated()), GroupResource::class);
    }

    /**
     * Update a group and its translations.
     *
     * @param  UpdateGroupRequest  $request  Validated update payload.
     * @param  Group  $group  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateGroupRequest $request, Group $group)
    {
        return $this->back(SaveGroupFeature::class, SaveGroupParcel::fromArray($request->validated())->setModel($group), GroupResource::class);
    }
}
