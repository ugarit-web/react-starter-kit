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
        Schema::create('contacts', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related entity with cascading deletion
            $table->foreignIdFor(Entity::class)->constrained('entities')->cascadeOnDelete();

            // Reference to the related contact type in taxonomy
            $table->foreignIdFor(Type::class, 'contact_type_id')->constrained('types');

            // Contact value (text)
            $table->string('contact_value');

            // Is primary (true/false flag)
            $table->boolean('is_primary')->default(false);

            // Is verified (true/false flag)
            $table->boolean('is_verified')->default(false);

            // Composite uniqueness preventing duplicate contact values per contact type
            $table->unique(['contact_type_id', 'contact_value']);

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
        Schema::dropIfExists('contacts');
    }
};
