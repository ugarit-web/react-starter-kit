<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;
use Ugarit\Artifacts\I18n\Models\Locale;

return new class extends Migration
{
    /**
     * Create the statistic_translations table structure.
     */
    public function up(): void
    {
        Schema::create('statistic_translations', function (Blueprint $table) {
            $table->id();

            // Localized name of the statistic.
            $table->string('name')->unique();

            // Reference to the parent statistic.
            // Cascade delete ensures translations are removed with the parent record.
            $table->foreignIdFor(Statistic::class)
                ->constrained()
                ->cascadeOnDelete();

            // Reference to the locale representing the translation language.
            // Restrict delete prevents removing a locale that is still in use.
            $table->foreignIdFor(Locale::class)
                ->constrained()
                ->restrictOnDelete();

            // Ensures one translation per statistic per locale.
            $table->unique(['statistic_id', 'locale_id']);

            // Created_at and updated_at timestamps.
            $table->timestamps();
        });
    }

    /**
     * Drop the statistic_translations table.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistic_translations');
    }
};
