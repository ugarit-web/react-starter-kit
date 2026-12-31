<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Outcomes\Artifact;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Registry\Enums\Artifact\Capabilities\SaveArtifactResult;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * The outcome of the Artifact capabilities.
 *
 * Supplies the Artifact placeholders of the feedback messages, naming the record from the data.
 */
readonly class ArtifactOutcome extends Outcome
{
    /**
     * The Artifact placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('registry::artifact.name'),
            'model_singular' => trans('registry::artifact.singular'),
            'model_plural' => trans('registry::artifact.plural'),
            'model_plural_definite' => trans('registry::artifact.plural_definite'),
            'routeBase' => 'artifact',
            'entity' => $subject instanceof Artifact ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveArtifactResult::SUCCESS || ! $subject instanceof Artifact) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('artifact.show', $subject), __('actions.view')),
        ];
    }
}
