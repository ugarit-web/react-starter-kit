<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rules\UniqueTranslation;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\SaveBranchTranslationCapability;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Models\BranchTranslation;

/**
 * Validates input for updating one Branch translation row (Capability layer).
 *
 * The row's locale does not change; "name" must stay unique within that locale.
 */
#[ForAction(SaveBranchTranslationCapability::class)]
class UpdateBranchTranslationRequest extends FormRequest
{
    public function rules(): array
    {
        $translation = $this->route('branch_translation');

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:64',
                new UniqueTranslation(
                    Branch::class,
                    locale: $translation instanceof BranchTranslation ? $translation->getLocaleCode() : null,
                    ignore: $translation instanceof BranchTranslation ? $translation->branch_id : null,
                ),
            ],
        ];
    }
}
