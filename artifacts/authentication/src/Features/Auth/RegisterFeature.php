<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Heritage\Support\Carbon;
use Heritage\Support\Facades\Hash;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\SaveCredentialCapability;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\SaveLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Password\SavePasswordCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Session\StartSessionCapability;
use Ugarit\Artifacts\Authentication\Enums\Auth\RegisterResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\RegisterParcel;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\SaveCredentialParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\SavePasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Session\Capabilities\StartSessionParcel;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\SaveContactCapability;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\SaveContactParcel;
use Ugarit\Artifacts\Identity\Capabilities\Entity\SaveEntityCapability;
use Ugarit\Artifacts\Identity\Features\Actor\SaveActorFeature;
use Ugarit\Artifacts\Identity\Parcels\Actor\Features\SaveActorParcel as SaveActorFeatureParcel;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\SaveEntityParcel;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeRepositoryInterface;
use Ugarit\Artifacts\Users\Features\User\SaveUserFeature;
use Ugarit\Artifacts\Users\Parcels\User\Features\SaveUserParcel as SaveUserFeatureParcel;

/**
 * Class RegisterFeature
 *
 * Pure ADA workflow orchestrator for registering a new user account.
 * Composes domain-level Features (SaveUserFeature, SaveActorFeature) and
 * model-level atomic Capabilities (Entity, Contact, Password, Credential,
 * LoginAudit, Session) inside a single transactional Flow pipeline.
 */
class RegisterFeature extends Feature
{
    /**
     * Initialize the feature with taxonomy and locale repositories.
     *
     * @param  TypeRepositoryInterface  $types  Repository for canonical taxonomy type resolution.
     * @param  LocaleRepositoryInterface  $locales  Repository for resolving active locale identifiers.
     */
    public function __construct(
        protected TypeRepositoryInterface $types,
        protected LocaleRepositoryInterface $locales,
    ) {}

    /**
     * Orchestrate the complete registration pipeline within a single transaction.
     *
     * Flow sequence:
     * 1. entity: SaveEntityCapability creates the root individual entity.
     * 2. user: SaveUserFeature creates the User record and its user_translations rows.
     * 3. emailContact: SaveContactCapability records the primary verified email channel.
     * 4. phoneContact: SaveContactCapability records an optional phone contact channel.
     * 5. password: SavePasswordCapability stores the hashed Argon2id password record.
     * 6. credential: SaveCredentialCapability records the primary password login credential.
     * 7. actor: SaveActorFeature creates the default Actor persona and its translations.
     * 8. audit: SaveLoginAuditCapability logs the registration security audit entry.
     * 9. session: StartSessionCapability dispatches Registered and opens the web session.
     *
     * @param  Parcel  $data  Incoming validated RegisterParcel payload.
     * @return Outcome AuthOutcome carrying RegisterResult and the newly created User model.
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof RegisterParcel) {
            return AuthOutcome::fromResult(RegisterResult::FAILED);
        }

        // Resolve canonical domain types from taxonomy without hardcoding domain logic.
        $individualType = $this->types->findByModelAndSlug('entity', 'individual');
        $emailType = $this->types->findByModelAndSlug('contact', 'email');
        $phoneType = $this->types->findByModelAndSlug('contact', 'phone');
        $actorType = $this->types->findFirstForModel('actor');
        $passwordCredType = $this->types->findByModelAndSlug('credential', 'password');

        // Build localized display name payloads for both UserTranslation and ActorTranslation.
        $displayName = ! empty($data->name) ? (string) $data->name : (string) $data->username;
        $actorTranslations = [
            'en' => ['display_name' => $displayName],
            'ar' => ['display_name' => $displayName],
        ];

        $userTranslations = [];
        foreach ($this->locales->all() as $locale) {
            $userTranslations[(int) $locale->id] = [
                'name' => $displayName,
            ];
        }

        return $this->flow(AuthOutcome::class, RegisterResult::FAILED)
            // Step 1: Create the root individual entity.
            ->step(
                'entity',
                SaveEntityCapability::class,
                fn () => new SaveEntityParcel(
                    entity_type_id: $individualType?->id ?? 1,
                    status: 'active',
                ),
                failWith: RegisterResult::FAILED,
            )

            // Step 2: Compose SaveUserFeature to persist User and its localized user_translations.
            ->step(
                'user',
                SaveUserFeature::class,
                fn (FlowState $state) => new SaveUserFeatureParcel(
                    entity_id: $state->entity->id,
                    username: (string) $data->username,
                    translations: $userTranslations,
                ),
                needs: 'entity',
            )

            // Step 3: Persist the primary email contact channel via Contact capability.
            ->step(
                'emailContact',
                SaveContactCapability::class,
                fn (FlowState $state) => new SaveContactParcel(
                    entity_id: $state->entity->id,
                    contact_type_id: $emailType?->id ?? 1,
                    contact_value: (string) $data->email,
                    is_primary: true,
                    is_verified: true,
                ),
                needs: 'entity',
            )

            // Step 4: Persist the optional phone contact channel when provided.
            ->step(
                'phoneContact',
                SaveContactCapability::class,
                fn (FlowState $state) => new SaveContactParcel(
                    entity_id: $state->entity->id,
                    contact_type_id: $phoneType?->id ?? 2,
                    contact_value: (string) $data->phone,
                    is_primary: false,
                    is_verified: false,
                ),
                optional: true,
                needs: 'entity',
                when: fn () => ! empty($data->phone),
            )

            // Step 5: Persist the centralized Argon2id password record via Password capability.
            ->step(
                'password',
                SavePasswordCapability::class,
                fn (FlowState $state) => new SavePasswordParcel(
                    user_id: $state->user->entity_id,
                    hash: Hash::make((string) $data->password),
                    algorithm: 'argon2id',
                    is_current: true,
                    status: 'active',
                    failed_attempts: 0,
                    password_changed_at: Carbon::now()->toDateTimeString(),
                ),
                needs: 'user',
            )

            // Step 6: Persist the primary login credential via Credential capability.
            ->step(
                'credential',
                SaveCredentialCapability::class,
                fn (FlowState $state) => new SaveCredentialParcel(
                    user_id: $state->user->entity_id,
                    credential_type_id: $passwordCredType?->id ?? 1,
                    identifier: $state->user->username,
                    is_active: true,
                ),
                needs: 'user',
            )

            // Step 7: Compose SaveActorFeature to create the default Actor and its translations.
            ->step(
                'actor',
                SaveActorFeature::class,
                fn (FlowState $state) => new SaveActorFeatureParcel(
                    entity_id: $state->entity->id,
                    context_id: null,
                    actor_type_id: $actorType?->id ?? 1,
                    is_active: true,
                    translations: $actorTranslations,
                ),
                needs: 'entity',
            )

            // Step 8: Persist the registration security audit entry via LoginAudit capability.
            ->step(
                'audit',
                SaveLoginAuditCapability::class,
                fn (FlowState $state) => new SaveLoginAuditParcel(
                    user_id: $state->user->entity_id,
                    identifier: $state->user->username,
                    status: 'success',
                    failure_reason: 'user_registered',
                    ip_address: $data->ip_address,
                    user_agent: $data->user_agent,
                ),
                needs: 'user',
            )

            // Step 9: Dispatch Registered and initialize the authenticated session.
            ->step(
                'session',
                StartSessionCapability::class,
                fn (FlowState $state) => new StartSessionParcel(
                    user: $state->user,
                    remember: false,
                    fire_registered_event: true,
                ),
                needs: 'user',
            )

            // Complete flow and return the newly registered User model.
            ->finish(fn (FlowState $state) => AuthOutcome::fromResult(
                RegisterResult::SUCCESS,
                $state->user,
            ));
    }
}
