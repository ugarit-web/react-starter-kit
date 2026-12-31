<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::createTranslatable('actors', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related entity with cascading deletion
            $table->foreignIdFor(Entity::class)->constrained('entities')->cascadeOnDelete();

            // Reference to the operational context entity (e.g. store), optional
            $table->foreignIdFor(Entity::class, 'context_id')->nullable()->constrained('entities')->nullOnDelete();

            // Reference to the related actor type in taxonomy
            $table->foreignIdFor(Type::class, 'actor_type_id')->constrained('types');

            // Is active (true/false flag)
            $table->boolean('is_active')->default(true);

            // Display name (text, translated)
            $table->string('display_name')->translatable();

            // Bio (text, translated, optional)
            $table->string('bio')->nullable()->translatable();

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
        Schema::dropIfExistsTranslatable('actors');
    }
};
