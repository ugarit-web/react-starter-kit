<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Migration: create_authentication_tables
 *
 * Owned by the Authentication artifact. Creates the tables required to support
 * authentication flows: password reset tokens and user session tracking.
 * The users table itself is owned by the Identity artifact and must be migrated first.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // --- Password Reset Tokens ----------------------------------------
        // Stores short-lived tokens sent via email to allow password resets.
        // The primary key is the email address to enforce one token per user.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            // User email address — acts as primary key (one token per email)
            $table->string('email')->primary();

            // Hashed reset token value sent to the user's inbox
            $table->string('token');

            // Timestamp when the token was created (used for expiry checks)
            $table->timestamp('created_at')->nullable();
        });

        // --- Sessions -------------------------------------------------------
        // Stores server-side session data for authenticated and guest users.
        Schema::create('sessions', function (Blueprint $table) {
            // Unique session identifier (cookie value)
            $table->string('id')->primary();

            // Foreign reference to the authenticated user (null for guests)
            $table->foreignIdFor(User::class, 'user_id')->nullable()->index();

            // Client IP address for security auditing
            $table->string('ip_address', 45)->nullable();

            // Raw User-Agent string from the HTTP request
            $table->text('user_agent')->nullable();

            // Serialized session payload
            $table->longText('payload');

            // Unix timestamp of the last activity — used for session expiry
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations — drops authentication support tables.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
