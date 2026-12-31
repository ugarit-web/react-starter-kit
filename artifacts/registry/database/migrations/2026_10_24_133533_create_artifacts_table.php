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
        Schema::createTranslatable('artifacts', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Unique URL-friendly slug identifier
            $table->string('slug')->unique();

            // Artifact type (text)
            $table->string('artifact_type');

            // Version (text)
            $table->string('version');

            // Is enabled (true/false flag)
            $table->boolean('is_enabled');

            // Name (text, translated)
            $table->string('name')->translatable();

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
        Schema::dropIfExistsTranslatable('artifacts');
    }
};
