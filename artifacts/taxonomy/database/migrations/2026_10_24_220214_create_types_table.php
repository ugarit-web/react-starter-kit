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
        Schema::createTranslatable('types', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Target model or domain scope this type is designated for (e.g. 'entity', 'actor', 'contact')
            $table->string('model')->index();

            // Unique URL-friendly slug identifier
            $table->string('slug');

            // Active (true/false flag)
            $table->boolean('active')->default(true);

            // Compound uniqueness constraint for slug per model scope
            $table->unique(['model', 'slug']);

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
        Schema::dropIfExistsTranslatable('types');
    }
};
