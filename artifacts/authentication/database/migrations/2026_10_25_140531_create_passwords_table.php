<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Users\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('passwords', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related user
            $table->foreignIdFor(User::class, 'user_id')->constrained('users', 'entity_id')->cascadeOnDelete();

            // Hash (text)
            $table->string('hash');

            // Algorithm (text)
            $table->string('algorithm')->default('argon2id');

            // Is current (true/false flag)
            $table->boolean('is_current')->default(true)->index();

            // Status (text: active, expired, revoked, temporary)
            $table->string('status')->default('active')->index();

            // Failed attempts (whole number)
            $table->integer('failed_attempts')->default(0);

            // Locked until (date and time, optional)
            $table->dateTime('locked_until')->nullable();

            // Expires at (date and time, optional)
            $table->dateTime('expires_at')->nullable();

            // Password changed at (date and time, optional)
            $table->dateTime('password_changed_at')->nullable();

            // Composite index for fast resolution of a user's active password
            $table->index(['user_id', 'is_current']);

            // Soft deletion timestamp for auditing and data safety
            $table->softDeletes();

            // Record creation and update timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passwords');
    }
};
