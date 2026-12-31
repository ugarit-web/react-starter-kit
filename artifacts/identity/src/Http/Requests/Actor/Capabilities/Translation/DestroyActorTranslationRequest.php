<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\DestroyActorTranslationCapability;

/**
 * Validates the deletion of one Actor translation, confirmed by typing its display name.
 */
#[ForAction(DestroyActorTranslationCapability::class)]
class DestroyActorTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('actor_translation');

        return [
            'display_name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->display_name] : []),
            ],
        ];
    }
}
