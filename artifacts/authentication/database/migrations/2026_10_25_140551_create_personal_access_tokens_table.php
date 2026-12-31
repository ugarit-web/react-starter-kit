<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Tokenable type (text)
            $table->string('tokenable_type');

            // Tokenable id (whole number)
            $table->integer('tokenable_id');

            // Name (text)
            $table->string('name');

            // Token (text, unique)
            $table->string('token')->unique();

            // Abilities (long text, optional)
            $table->text('abilities')->nullable();

            // Last used at (date and time, optional)
            $table->dateTime('last_used_at')->nullable();

            // Expires at (date and time, optional)
            $table->dateTime('expires_at')->nullable();

            // Composite index for morph lookup
            $table->index(['tokenable_type', 'tokenable_id']);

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
        Schema::dropIfExists('personal_access_tokens');
    }
};
