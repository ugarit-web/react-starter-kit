<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\SaveActorTranslationCapability;

/**
 * Validates the update of one Actor translation; its locale does not change.
 */
#[ForAction(SaveActorTranslationCapability::class)]
class UpdateActorTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'display_name' => 'required|string',
            'bio' => 'required|string',
        ];
    }
}
