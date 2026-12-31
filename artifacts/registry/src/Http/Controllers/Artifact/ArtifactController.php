<?php

namespace Ugarit\Artifacts\Registry\Http\Controllers\Artifact;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Capabilities\Summary\ShowSummaryCapability;

/**
 * Handles the HTTP endpoint of the Registry artifact summary.
 *
 * It answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ArtifactController extends Controller
{
    /**
     * Show the summary of the artifact.
     *
     * @return mixed
     */
    public function show()
    {
        return $this->page(ShowSummaryCapability::class, null, 'registry::summary/Show');
    }
}
