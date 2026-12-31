<?php

namespace Ugarit\Artifacts\Company\Http\Controllers\Artifact;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Company\Capabilities\Artifact\ShowArtifactCapability;

/**
 * Handles the HTTP endpoint of the Company artifact summary.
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
        return $this->page(ShowArtifactCapability::class, null, 'company::artifact/Show');
    }
}
