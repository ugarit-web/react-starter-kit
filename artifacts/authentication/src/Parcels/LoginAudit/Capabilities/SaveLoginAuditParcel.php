<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The LoginAudit attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveLoginAuditParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $user_id  The user_id column.
     * @param  string|null  $identifier  The identifier column.
     * @param  string|null  $ip_address  The ip_address column.
     * @param  string|null  $user_agent  The user_agent column.
     * @param  string|null  $status  The status column.
     * @param  string|null  $failure_reason  The failure_reason column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $user_id = null,
        public ?string $identifier = null,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
        public ?string $status = null,
        public ?string $failure_reason = null,
    ) {}
}
