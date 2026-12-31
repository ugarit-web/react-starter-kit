<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Support;

use Heritage\Contracts\Session\Session;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Manages the active operational Actor stored in the current user session.
 *
 * Authentication (password / 2FA / passkey) stays on User, while ActorContext tracks
 * which operational Actor (personal or organization context) the authenticated User
 * is currently acting on behalf of.
 */
class ActorContext
{
    /**
     * Session key used to store the active actor identifier.
     */
    public const SESSION_KEY = 'active_actor_id';

    /**
     * Cached Actor model resolved for the current request lifecycle.
     */
    protected ?Actor $resolved = null;

    /**
     * Tracks whether the current request's Actor has already been queried.
     */
    protected bool $loaded = false;

    /**
     * Create a new ActorContext instance.
     *
     * @param  Session  $session  The active session store.
     * @param  ActorRepositoryInterface  $actors  Repository contract for Actor lookups.
     */
    public function __construct(
        protected Session $session,
        protected ActorRepositoryInterface $actors,
    ) {}

    /**
     * Get the currently active actor identifier from the session.
     *
     * @return int|null
     */
    public function id(): ?int
    {
        $id = $this->session->get(self::SESSION_KEY);

        return is_numeric($id) ? (int) $id : null;
    }

    /**
     * Resolve the currently active Actor model through the repository boundary.
     *
     * @return Actor|null
     */
    public function current(): ?Actor
    {
        if ($this->loaded) {
            return $this->resolved;
        }

        $this->loaded = true;
        $id = $this->id();

        if ($id === null) {
            return $this->resolved = null;
        }

        $actor = $this->actors->find($id);

        // Automatically clear stale or deactivated actors from the session
        if (! $actor instanceof Actor || ! $actor->is_active) {
            $this->clear();

            return null;
        }

        return $this->resolved = $actor;
    }

    /**
     * Bind an active Actor to the current session.
     *
     * @param  Actor  $actor  The operational Actor to activate.
     * @return void
     */
    public function set(Actor $actor): void
    {
        $this->session->put(self::SESSION_KEY, $actor->id);
        $this->resolved = $actor;
        $this->loaded = true;
    }

    /**
     * Safely switch the active Actor for an authenticated User after verifying
     * ownership and active status.
     *
     * @param  User  $user  The authenticated human User.
     * @param  Actor  $actor  The candidate operational Actor.
     * @return bool True when the switch succeeded; false if unauthorized or inactive.
     */
    public function switch(User $user, Actor $actor): bool
    {
        if ((int) $actor->entity_id !== (int) $user->entity_id || ! $actor->is_active) {
            return false;
        }

        $this->set($actor);

        return true;
    }

    /**
     * Clear the active Actor from the current session and request cache.
     *
     * @return void
     */
    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
        $this->resolved = null;
        $this->loaded = true;
    }
}
