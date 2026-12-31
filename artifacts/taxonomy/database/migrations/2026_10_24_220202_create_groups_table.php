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
        Schema::createTranslatable('groups', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Unique URL-friendly slug identifier
            $table->string('slug')->unique();

            // Active (true/false flag)
            $table->boolean('active');

            // Name (text, translated)
            $table->string('name')->translatable();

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
        Schema::dropIfExistsTranslatable('groups');
    }
};
