<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;
use Ugarit\Artifacts\Users\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('login_audits', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related user (optional)
            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users', 'entity_id')->nullOnDelete();

            // Identifier (username or email attempted)
            $table->string('identifier')->index();

            // Ip address (text, optional)
            $table->string('ip_address', 45)->nullable();

            // User agent (long text, optional)
            $table->text('user_agent')->nullable();

            // Status (text: success, failed, locked, 2fa_required)
            $table->string('status')->index();

            // Failure reason (text, optional)
            $table->string('failure_reason')->nullable();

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
        Schema::dropIfExists('login_audits');
    }
};
