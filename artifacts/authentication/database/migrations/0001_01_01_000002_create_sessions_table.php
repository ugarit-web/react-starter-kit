<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Migration: create_sessions_table
 *
 * Owned by the Authentication artifact. Stores server-side session data
 * for authenticated and guest users.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};