<?php

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Company\Models\Branch;

return new class extends Migration
{
    /**
     * Create the departments table: each department belongs to one branch.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            // A branch with departments cannot be force-deleted.
            $table->foreignIdFor(Branch::class)->constrained('branches')->restrictOnDelete();

            $table->string('slug')->unique();
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Drop the departments table.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
