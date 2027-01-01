<?php

declare(strict_types=1);

namespace Apps\Auth\Concerns;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Trait ProfileValidationRules
 *
 * Shared profile validation rule definitions reused by registration
 * actions and panel profile settings requests.
 */
trait ProfileValidationRules
{
    /**
     * Get the validation rules used to validate user profiles.
     *
     * @param  int|null  $userId  Optional user ID to exclude from email uniqueness checks.
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function profileRules(?int $userId = null): array
    {
        return [
            'name' => $this->nameRules(),
            'email' => $this->emailRules($userId),
        ];
    }

    /**
     * Get the validation rules used to validate user names.
     *
     * @return array<int, ValidationRule|array<mixed>|string>
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:255'];
    }

    /**
     * Get the validation rules used to validate user emails.
     *
     * @param  int|null  $userId  Optional user ID to exclude from uniqueness checks.
     * @return array<int, ValidationRule|array<mixed>|string>
     */
    protected function emailRules(?int $userId = null): array
    {
        return [
            'required',
            'string',
            'email',
            'max:255',
            $userId === null
                ? Rule::unique(User::class, 'username')
                : Rule::unique(User::class, 'username')->ignore($userId, 'entity_id'),
        ];
    }
}
