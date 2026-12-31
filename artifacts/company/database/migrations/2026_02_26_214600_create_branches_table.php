<?php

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
        Schema::createTranslatable('branches', function (Blueprint $table) {
            $table->id();

            // Unique slug used for URLs or internal identification.
            $table->string('slug')->unique();

            // Localized name of the branch (automatically mapped to branch_translations).
            $table->string('name')->translatable()->unique();

            // Indicates whether the branch is active/visible.
            $table->boolean('active')->default(true);

            // Enables soft deletion (keeps records for recovery/auditing), on branch_translations too.
            $table->softDeletes()->withTranslations();

            // Created_at and updated_at timestamps.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExistsTranslatable('branches');
    }
};
