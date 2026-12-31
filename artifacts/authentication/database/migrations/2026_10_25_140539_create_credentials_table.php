<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Users\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('credentials', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related user
            $table->foreignIdFor(User::class, 'user_id')->constrained('users', 'entity_id')->cascadeOnDelete();

            // Reference to the related credential type
            $table->foreignIdFor(Type::class, 'credential_type_id')->constrained('types');

            // Identifier (e.g. username, email, oauth subject)
            $table->string('identifier');

            // Secret (text, optional: token, secret key, refresh token)
            $table->string('secret')->nullable();

            // Is active (true/false flag)
            $table->boolean('is_active')->default(true)->index();

            // Expires at (date and time, optional)
            $table->dateTime('expires_at')->nullable();

            // Last used at (date and time, optional)
            $table->dateTime('last_used_at')->nullable();

            // Unique composite to guarantee distinct credentials per user and type
            $table->unique(['user_id', 'credential_type_id', 'identifier']);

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
        Schema::dropIfExists('credentials');
    }
};
