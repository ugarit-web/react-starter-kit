<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Outcomes\Classification;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Taxonomy\Enums\Classification\Capabilities\SaveClassificationResult;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * The outcome of the Classification capabilities.
 *
 * Supplies the Classification placeholders of the feedback messages, naming the record from the data.
 */
readonly class ClassificationOutcome extends Outcome
{
    /**
     * The Classification placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('taxonomy::classification.name'),
            'model_singular' => trans('taxonomy::classification.singular'),
            'model_plural' => trans('taxonomy::classification.plural'),
            'model_plural_definite' => trans('taxonomy::classification.plural_definite'),
            'routeBase' => 'classification',
            'entity' => $subject instanceof Classification ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveClassificationResult::SUCCESS || ! $subject instanceof Classification) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('classification.show', $subject), __('actions.view')),
        ];
    }
}
