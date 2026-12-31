<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the statistics table structure.
     */
    public function up(): void
    {
        Schema::create('statistics', function (Blueprint $table) {
            $table->id();

            // Statistic number
            $table->unsignedBigInteger('no')->unique();

            // Unique slug used for URLs or internal identification.
            $table->string('slug')->unique();

            // Indicates whether the statistic is active/visible.
            $table->boolean('active')->default(true);

            // Enables soft deletion (keeps records for recovery/auditing).
            $table->softDeletes();

            // Created_at and updated_at timestamps.
            $table->timestamps();
        });
    }

    /**
     * Drop the statistics table.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistics');
    }
};
