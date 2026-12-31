<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\DestroyBranchTranslationCapability;
use Ugarit\Artifacts\Company\Models\BranchTranslation;

/**
 * Validates input for deleting one Branch translation row (Capability layer).
 */
#[ForAction(DestroyBranchTranslationCapability::class)]
class DestroyBranchTranslationRequest extends FormRequest
{
    public function rules(): array
    {
        $translation = $this->route('branch_translation');

        return [
            // The user confirms by typing the name of the translation being deleted.
            'name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof BranchTranslation ? [$translation->name] : []),
            ],
        ];
    }
}
