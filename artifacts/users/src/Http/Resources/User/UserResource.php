<?php

namespace Ugarit\Artifacts\Users\Http\Resources\User;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a User.
 */
class UserResource extends JsonResource
{
    /**
     * Disable the default "data" wrapper for this resource.
     *
     * @var string|null
     */
    public static $wrap = null;

    /**
     * Transform the resource into its API array representation.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $translations = [];

        if ($this->relationLoaded('translations')) {
            foreach ($this->getRelation('translations') as $row) {
                $code = class_exists(\Ugarit\Artifacts\L10n\Helpers\LocaleHelper::class)
                    ? (\Ugarit\Artifacts\L10n\Helpers\LocaleHelper::getLocaleCode((int) $row->locale_id) ?? (string) $row->locale_id)
                    : (string) $row->locale_id;

                $translations[$code] = [
                    'locale_id' => $row->locale_id,
                    'name' => $row->name,
                    'bio' => $row->bio,
                ];
            }
        }

        return [
            'id' => $this->id,
            'entity_id' => $this->entity_id,
            'username' => $this->username,
            'name' => $this->name,
            'display_name' => $this->name,
            'bio' => $this->bio,
            'email' => $this->email,
            'translations' => (object) $translations,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
