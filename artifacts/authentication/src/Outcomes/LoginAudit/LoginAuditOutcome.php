<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Outcomes\LoginAudit;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authentication\Enums\LoginAudit\Capabilities\SaveLoginAuditResult;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;

/**
 * The outcome of the LoginAudit capabilities.
 *
 * Supplies the LoginAudit placeholders of the feedback messages, naming the record from the data.
 */
readonly class LoginAuditOutcome extends Outcome
{
    /**
     * The LoginAudit placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authentication::login_audit.name'),
            'model_singular' => trans('authentication::login_audit.singular'),
            'model_plural' => trans('authentication::login_audit.plural'),
            'model_plural_definite' => trans('authentication::login_audit.plural_definite'),
            'routeBase' => 'login-audit',
            'entity' => $subject instanceof LoginAudit ? $subject->getRouteKey() : null,
        ];
    }

    /**
     * Offer to view the record once it is saved.
     *
     * @return array<int, Action>
     */
    public function actions(): array
    {
        $subject = $this->subject();

        if ($this->result !== SaveLoginAuditResult::SUCCESS || ! $subject instanceof LoginAudit) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('login-audit.show', $subject), __('actions.view')),
        ];
    }
}
