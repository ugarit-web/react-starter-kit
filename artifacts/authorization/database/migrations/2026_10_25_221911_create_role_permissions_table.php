<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related role
            $table->foreignIdFor(Role::class)->constrained('roles')->cascadeOnDelete();

            // Reference to the related permission
            $table->foreignIdFor(Permission::class)->constrained('permissions')->cascadeOnDelete();

            // Unique constraint to prevent duplicate permission assignment to a role
            $table->unique(['role_id', 'permission_id']);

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
        Schema::dropIfExists('role_permissions');
    }
};
