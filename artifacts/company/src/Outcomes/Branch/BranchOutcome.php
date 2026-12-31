<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Outcomes\Branch;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\SaveBranchResult;
use Ugarit\Artifacts\Company\Enums\Branch\Features\SaveBranchResult as SaveBranchFeatureResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Models\BranchTranslation;

/**
 * The outcome of every Branch capability and feature.
 *
 * Built with BranchOutcome::fromResult($result, $data, $context). It supplies the Branch
 * placeholders of the feedback messages, naming the entity from the data, and the follow-up
 * actions of a saved branch.
 */
readonly class BranchOutcome extends Outcome
{
    /**
     * The Branch placeholders: model names, route base and the entity carried by the outcome
     * (a branch's slug, a translation's name).
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('company::branch.name'),
            'model_singular' => trans('company::branch.singular'),
            'model_plural' => trans('company::branch.plural'),
            'model_plural_definite' => trans('company::branch.plural_definite'),
            'routeBase' => 'branch',
            'entity' => match (true) {
                $subject instanceof Branch => $subject->slug,
                $subject instanceof BranchTranslation => $subject->name,
                default => null,
            },
        ];
    }

    /**
     * Offer to view the branch once it is saved.
     *
     * @return array<int, Action>
     */
    public function actions(): array
    {
        $subject = $this->subject();
        $saved = in_array($this->result, [
            SaveBranchResult::SUCCESS,
            SaveBranchFeatureResult::SUCCESS,
            SaveBranchFeatureResult::SUCCESS_NO_TRANSLATION,
        ], true);

        if (! $saved || ! $subject instanceof Branch) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('branch.show', $subject->id), __('actions.view')),
        ];
    }
}
