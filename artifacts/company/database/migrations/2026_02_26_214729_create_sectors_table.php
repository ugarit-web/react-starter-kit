<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the sectors table structure.
     */
    public function up(): void
    {
        Schema::create('sectors', function (Blueprint $table) {
            $table->id();

            // Unique slug used for URLs or internal identification.
            $table->string('slug')->unique();

            // Indicates whether the sector is active/visible.
            $table->boolean('active')->default(true);

            // Enables soft deletion (keeps records for recovery/auditing).
            $table->softDeletes();

            // Created_at and updated_at timestamps.
            $table->timestamps();
        });
    }

    /**
     * Drop the sectors table.
     */
    public function down(): void
    {
        Schema::dropIfExists('sectors');
    }
};
