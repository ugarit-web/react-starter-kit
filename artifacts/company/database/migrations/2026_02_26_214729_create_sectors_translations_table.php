<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Company\Models\Sector\Sector;
use Ugarit\Artifacts\I18n\Models\Locale;

return new class extends Migration
{
    /**
     * Create the sector_translations table structure.
     */
    public function up(): void
    {
        Schema::create('sector_translations', function (Blueprint $table) {
            $table->id();

            // Localized name of the sector.
            $table->string('name')->unique();

            // Reference to the parent sector.
            // Cascade delete ensures translations are removed with the parent record.
            $table->foreignIdFor(Sector::class)
                ->constrained()
                ->cascadeOnDelete();

            // Reference to the locale representing the translation language.
            // Restrict delete prevents removing a locale that is still in use.
            $table->foreignIdFor(Locale::class)
                ->constrained()
                ->restrictOnDelete();

            // Ensures one translation per sector per locale.
            $table->unique(['sector_id', 'locale_id']);

            // Created_at and updated_at timestamps.
            $table->timestamps();
        });
    }

    /**
     * Drop the sector_translations table.
     */
    public function down(): void
    {
        Schema::dropIfExists('sector_translations');
    }
};
