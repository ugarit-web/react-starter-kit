<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Group\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\DestroyGroupTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\SaveGroupTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\Translation\DestroyGroupTranslationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\Translation\StoreGroupTranslationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\Translation\UpdateGroupTranslationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Group\Translation\GroupTranslationResource;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation\DestroyGroupTranslationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation\SaveGroupTranslationParcel;

/**
 * Handles the HTTP endpoints of the Group translations, nested under their group.
 */
class GroupTranslationController extends Controller
{
    /**
     * Create the translation of a group for one locale.
     *
     * @param  StoreGroupTranslationRequest  $request  Validated creation payload.
     * @param  Group  $group  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreGroupTranslationRequest $request, Group $group)
    {
        return $this->back(
            SaveGroupTranslationCapability::class,
            SaveGroupTranslationParcel::fromArray([...$request->validated(), 'group_id' => $group->id]),
            GroupTranslationResource::class,
        );
    }

    /**
     * Update a translation of a group.
     *
     * @param  UpdateGroupTranslationRequest  $request  Validated update payload.
     * @param  Group  $group  Resolved via route-model binding.
     * @param  RuntimeTranslation  $groupTranslation  Resolved through the group (404 for another group's).
     * @return mixed
     */
    public function update(UpdateGroupTranslationRequest $request, Group $group, RuntimeTranslation $groupTranslation)
    {
        return $this->back(
            SaveGroupTranslationCapability::class,
            SaveGroupTranslationParcel::fromArray($request->validated())->setModel($groupTranslation),
            GroupTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a group.
     *
     * @param  DestroyGroupTranslationRequest  $request  Validated deletion payload.
     * @param  Group  $group  Resolved via route-model binding.
     * @param  RuntimeTranslation  $groupTranslation  Resolved through the group (404 for another group's).
     * @return mixed
     */
    public function destroy(DestroyGroupTranslationRequest $request, Group $group, RuntimeTranslation $groupTranslation)
    {
        return $this->back(
            DestroyGroupTranslationCapability::class,
            DestroyGroupTranslationParcel::fromArray(['group_id' => $group->id])->setModel($groupTranslation),
        );
    }
}
