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
        Schema::create('stock_opname_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_number', 50);
            $table->unsignedBigInteger('location_id');
            $table->dateTime('snapshot_at', 6);
            $table->string('status', 30)->default('draft');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->dateTime('posted_at', 6)->nullable();
            $table->unsignedBigInteger('adjustment_document_id')->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('deleted_at', 6)->nullable();
            $table->timestamps();

            $table->unique('session_number', 'stock_opname_sessions_session_number_unique');
            $table->unique('adjustment_document_id', 'stock_opname_sessions_adjustment_document_id_unique');
            $table->index('location_id', 'stock_opname_sessions_location_id_index');
            $table->index('status', 'stock_opname_sessions_status_index');
            $table->index('snapshot_at', 'stock_opname_sessions_snapshot_at_index');
            $table->index('created_by', 'stock_opname_sessions_created_by_index');
            $table->index('posted_by', 'stock_opname_sessions_posted_by_index');

            $table->foreign('location_id', 'stock_opname_sessions_location_id_foreign')
                ->references('id')
                ->on('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('created_by', 'stock_opname_sessions_created_by_foreign')
                ->references('id')
                ->on('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('posted_by', 'stock_opname_sessions_posted_by_foreign')
                ->references('id')
                ->on('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('adjustment_document_id', 'stock_opname_sessions_adjustment_document_id_foreign')
                ->references('id')
                ->on('inventory_documents')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });

        DB::statement("ALTER TABLE `stock_opname_sessions` ADD CONSTRAINT `stock_opname_sessions_status_check` CHECK (`status` IN ('draft','posted'))");
        DB::statement("ALTER TABLE `stock_opname_sessions` ADD CONSTRAINT `stock_opname_sessions_posted_state_check` CHECK ((`status` = 'draft' AND `posted_by` IS NULL AND `posted_at` IS NULL) OR (`status` = 'posted' AND `posted_by` IS NOT NULL AND `posted_at` IS NOT NULL))");
        DB::statement("ALTER TABLE `stock_opname_sessions` ADD CONSTRAINT `stock_opname_sessions_deleted_at_draft_check` CHECK (`deleted_at` IS NULL OR `status` = 'draft')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opname_sessions');
    }
};
