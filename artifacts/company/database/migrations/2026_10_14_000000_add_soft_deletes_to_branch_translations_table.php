<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\DB;
use Heritage\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Soft delete branch translations in databases created before
     * softDeletes()->withTranslations() was added to the branches migration.
     */
    public function up(): void
    {
        if (Schema::hasColumn('branch_translations', 'deleted_at')) {
            return;
        }

        Schema::table('branch_translations', function (Blueprint $table) {
            $table->softDeletes();
        });

        if (Schema::supportsPartialIndexes()) {
            Schema::table('branch_translations', function (Blueprint $table) {
                $table->dropUnique(['locale_id', 'name']);
            });

            DB::statement('create unique index branch_translations_locale_id_name_unique on branch_translations (locale_id, name) where deleted_at is null');
        }
    }

    /**
     * Remove the soft delete column and restore the plain unique index.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('branch_translations', 'deleted_at')) {
            return;
        }

        DB::table('branch_translations')->whereNotNull('deleted_at')->delete();

        if (Schema::supportsPartialIndexes()) {
            Schema::table('branch_translations', function (Blueprint $table) {
                $table->dropUnique(['locale_id', 'name']);
            });
        }

        Schema::table('branch_translations', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        if (Schema::supportsPartialIndexes()) {
            Schema::table('branch_translations', function (Blueprint $table) {
                $table->unique(['locale_id', 'name']);
            });
        }
    }
};
