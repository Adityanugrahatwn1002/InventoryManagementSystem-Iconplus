<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action', 50);
            $table->string('auditable_type', 100);
            $table->unsignedBigInteger('auditable_id');
            $table->json('metadata')->nullable();
            $table->dateTime('occurred_at', 6);

            $table->index(['auditable_type', 'auditable_id'], 'audit_logs_auditable_index');
            $table->index('actor_id', 'audit_logs_actor_id_index');
            $table->index('action', 'audit_logs_action_index');
            $table->index('occurred_at', 'audit_logs_occurred_at_index');

            $table->foreign('actor_id', 'audit_logs_actor_id_foreign')
                ->references('id')
                ->on('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });

        DB::statement("ALTER TABLE `audit_logs` ADD CONSTRAINT `audit_logs_action_check` CHECK (`action` IN ('create','update','post','cancel'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
