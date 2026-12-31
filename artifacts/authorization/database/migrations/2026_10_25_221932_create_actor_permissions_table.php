<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Models\Entity;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actor_permissions', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related actor
            $table->foreignIdFor(Actor::class)->constrained('actors')->cascadeOnDelete();

            // Reference to the related permission
            $table->foreignIdFor(Permission::class)->constrained('permissions')->cascadeOnDelete();

            // Context id referencing the entity scope (optional)
            $table->foreignIdFor(Entity::class, 'context_id')->nullable()->constrained('entities')->nullOnDelete();

            // Is granted (true for grant, false for explicit deny/revocation)
            $table->boolean('is_granted')->default(true);

            // Unique composite to guarantee single override per actor, permission, and context
            $table->unique(['actor_id', 'permission_id', 'context_id']);

            // Expires at (date and time, optional)
            $table->dateTime('expires_at')->nullable();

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
        Schema::dropIfExists('actor_permissions');
    }
};
