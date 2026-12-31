<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

return new class extends Migration
{
    /**
     * Create the metrics table structure.
     */
    public function up(): void
    {
        Schema::create('metrics', function (Blueprint $table) {
            $table->id();

            // Polymorphic relation columns — independent, can belong to any model.
            $table->nullableMorphs('metricable');

            // Direct relation to the owning Statistic.
            // Cascade delete removes metrics when the statistic is deleted.
            $table->foreignIdFor(Statistic::class)
                ->constrained()
                ->cascadeOnDelete();

            // Indicates whether the metric is active/visible.
            $table->boolean('active')->default(true);

            // Created_at and updated_at timestamps.
            $table->timestamps();
        });
    }

    /**
     * Drop the metrics table.
     */
    public function down(): void
    {
        Schema::dropIfExists('metrics');
    }
};
