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
        Schema::createTranslatable('roles', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Name (text, unique)
            $table->string('name')->unique();

            // Unique URL-friendly slug identifier
            $table->string('slug')->unique();

            // Scope (text: global, store, organization)
            $table->string('scope')->default('global')->index();

            // Is system (true/false flag)
            $table->boolean('is_system')->default(false)->index();

            // Display name (text, translated)
            $table->string('display_name')->translatable();

            // Description (long text, translated, optional)
            $table->text('description')->nullable()->translatable();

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
        Schema::dropIfExistsTranslatable('roles');
    }
};
