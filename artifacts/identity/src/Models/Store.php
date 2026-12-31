<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

/**
 * Backwards compatibility bridge for the Store model.
 * The canonical Store model now resides in Ugarit\Artifacts\Stores\Models\Store.
 *
 * @deprecated Use \Ugarit\Artifacts\Stores\Models\Store directly.
 */
class Store extends \Ugarit\Artifacts\Stores\Models\Store
{
}
