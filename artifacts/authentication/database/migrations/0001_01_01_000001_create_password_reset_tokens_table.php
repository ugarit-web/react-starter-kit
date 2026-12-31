<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;

/**
 * Migration: create_password_reset_tokens_table
 *
 * Owned by the Authentication artifact. Stores short-lived tokens used
 * for email-based password reset flows.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            // User email address — acts as primary key (one token per email)
            $table->string('email')->primary();

            // Hashed reset token value sent to the user's inbox
            $table->string('token');

            // Timestamp when the token was created (used for expiry checks)
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};