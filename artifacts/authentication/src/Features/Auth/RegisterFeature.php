<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\RecordLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\SaveUserPasswordCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\SaveCredentialCapability;
use Ugarit\Artifacts\Authentication\Enums\Auth\RegisterResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\RegisterParcel;
use Ugarit\Artifacts\Authentication\Parcels\Auth\SaveUserPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\SaveCredentialParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\SaveContactCapability;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\SaveContactParcel;
use Ugarit\Artifacts\Identity\Capabilities\Actor\SaveActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\SaveActorTranslationCapability;
use Ugarit\Artifacts\Identity\Capabilities\Entity\SaveEntityCapability;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\SaveActorParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\SaveActorTranslationParcel;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\SaveEntityParcel;
use Ugarit\Artifacts\Users\Capabilities\User\SaveUserCapability;
use Ugarit\Artifacts\Users\Parcels\User\Capabilities\SaveUserParcel;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeRepositoryInterface;

/**
 * Class RegisterFeature
 *
 * Pure ADA workflow orchestrator for entity user registration.
 * Composes atomic capabilities across Entity, User, Contacts, Password, Credential,
 * Actor, and Actor Translations within a single transactional Flow pipeline.
 */
class RegisterFeature extends Feature
{
    /**
     * Initialize the feature with the taxonomy repository for type lookups.
     *
     * @param TypeRepositoryInterface $types Repository for taxonomy type resolution.
     */
    public function __construct(
        protected TypeRepositoryInterface $types,
    ) {}

    /**
     * Execute the registration workflow through the transactional Flow engine.
     *
     * Flow sequence inside one transaction:
     * 1. entity: SaveEntityCapability creates the root individual entity.
     * 2. user: SaveUserCapability creates the user record referencing the entity.
     * 3. emailContact: SaveContactCapability records the primary verified email contact channel.
     * 4. phoneContact: SaveContactCapability records optional phone contact channel.
     * 5. password: SaveUserPasswordCapability sets the Argon2id password centrally.
     * 6. credential: SaveCredentialCapability creates the password credential record.
     * 7. actor: SaveActorCapability creates the operational actor persona.
     * 8. actorTranslations: SaveActorTranslationCapability persists multilingual display_name translations.
     * 9. audit: RecordLoginAuditCapability logs successful registration security audit.
     * 10. finish: Completes flow and returns successful AuthOutcome carrying the newly created User model.
     *
     * @param Parcel $data Incoming registration parcel boundary.
     * @return Outcome Unified outcome envelope carrying the result and data payload.
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof RegisterParcel) {
            return AuthOutcome::fromResult(RegisterResult::FAILED);
        }

        // 1. Resolve canonical domain types from taxonomy repository
        $individualType = $this->types->findByModelAndSlug('entity', 'individual');
        $emailType = $this->types->findByModelAndSlug('contact', 'email');
        $phoneType = $this->types->findByModelAndSlug('contact', 'phone');
        $actorType = $this->types->findFirstForModel('actor');
        $passwordCredType = $this->types->findByModelAndSlug('credential', 'password');

        $displayName = ! empty($data->name) ? $data->name : $data->username;
        $translations = [
            'en' => ['display_name' => $displayName],
            'ar' => ['display_name' => $displayName],
        ];

        return $this->flow(AuthOutcome::class, RegisterResult::FAILED)
            // Step 1: Save the root individual entity
            ->step('entity', SaveEntityCapability::class, fn () => new SaveEntityParcel(
                entity_type_id: $individualType?->id ?? 1,
                status: 'active',
            ), failWith: RegisterResult::FAILED)

            // Step 2: Save the user record attached to the entity
            ->step('user', SaveUserCapability::class, fn (FlowState $state) => new SaveUserParcel(
                entity_id: $state->entity->id,
                username: $data->username,
            ), needs: 'entity')

            // Step 3: Save the primary verified email contact channel
            ->step('emailContact', SaveContactCapability::class, fn (FlowState $state) => new SaveContactParcel(
                entity_id: $state->entity->id,
                contact_type_id: $emailType?->id ?? 1,
                contact_value: $data->email,
                is_primary: true,
                is_verified: true,
            ), needs: 'entity')

            // Step 4: Save optional secondary phone contact channel when provided
            ->step('phoneContact', SaveContactCapability::class, fn (FlowState $state) => new SaveContactParcel(
                entity_id: $state->entity->id,
                contact_type_id: $phoneType?->id ?? 2,
                contact_value: $data->phone,
                is_primary: false,
                is_verified: false,
            ), optional: true, needs: 'entity', when: fn () => ! empty($data->phone))

            // Step 5: Save centralized Argon2id password via password manager
            ->step('password', SaveUserPasswordCapability::class, fn (FlowState $state) => new SaveUserPasswordParcel(
                user: $state->user,
                password: (string) $data->password,
            ), needs: 'user')

            // Step 6: Save primary password credential
            ->step('credential', SaveCredentialCapability::class, fn (FlowState $state) => new SaveCredentialParcel(
                user_id: $state->user->entity_id,
                credential_type_id: $passwordCredType?->id ?? 1,
                identifier: $state->user->username,
                is_active: true,
            ), needs: 'user')

            // Step 7: Save primary operational actor persona
            ->step('actor', SaveActorCapability::class, fn (FlowState $state) => new SaveActorParcel(
                entity_id: $state->entity->id,
                context_id: null,
                actor_type_id: $actorType?->id ?? 1,
                is_active: true,
            ), needs: 'entity')

            // Step 8: Save actor display name translations via translation capability per locale
            ->each('actorTranslations', $translations, fn (array $attributes, string $locale, FlowState $state) => Call::to(
                SaveActorTranslationCapability::class,
                new SaveActorTranslationParcel(
                    actor_id: $state->actor->id,
                    locale: $locale,
                    display_name: $attributes['display_name'],
                )
            ), needs: 'actor')

            // Step 9: Record registration security audit log
            ->step('audit', RecordLoginAuditCapability::class, fn (FlowState $state) => new SaveLoginAuditParcel(
                user_id: $state->user->entity_id,
                identifier: $state->user->username,
                status: 'success',
                failure_reason: 'user_registered',
                ip_address: $data->ip_address,
                user_agent: $data->user_agent,
            ), needs: 'user')

            // Step 10: Complete flow and return successful AuthOutcome with newly registered user
            ->finish(fn (FlowState $state) => AuthOutcome::fromResult(
                RegisterResult::SUCCESS,
                $state->user
            ));
    }
}
