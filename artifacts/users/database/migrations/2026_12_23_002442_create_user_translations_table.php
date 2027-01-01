<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Migration: create_user_translations_table
 *
 * Stores localized personal identity fields (name, bio) for User accounts,
 * keeping Actor dedicated strictly to operational context and roles.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('user_translations', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Foreign key referencing the owning user account (users.entity_id)
            $table->foreignIdFor(User::class, 'user_id')->constrained('users', 'entity_id')->cascadeOnDelete();

            // Foreign key referencing the locale of this translation row
            $table->foreignIdFor(Locale::class)->constrained('locales')->cascadeOnDelete();

            // Localized display name for the human user
            $table->string('name');

            // Optional localized biography / short description
            $table->text('bio')->nullable();

            // Ensure at most one translation row per user and locale
            $table->unique(['user_id', 'locale_id']);

            // Audit timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('user_translations');
    }
};
