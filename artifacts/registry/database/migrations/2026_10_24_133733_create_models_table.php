<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Registry\Models\Artifact;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::createTranslatable('models', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related artifact
            $table->foreignIdFor(Artifact::class)->constrained();

            // Name (text, unique)
            $table->string('name')->unique();

            // Class path (text, unique)
            $table->string('class_path')->unique();

            // Is active (true/false flag)
            $table->boolean('is_active');

            // Display name (text, translated)
            $table->string('display_name')->translatable();

            // Description (text, translated)
            $table->string('description')->translatable();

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
        Schema::dropIfExistsTranslatable('models');
    }
};
