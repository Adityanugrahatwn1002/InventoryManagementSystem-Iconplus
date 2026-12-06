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
        Schema::create('inventory_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 50);
            $table->string('document_type', 30);
            $table->date('document_date');
            $table->string('status', 30)->default('draft');
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('posted_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->dateTime('posted_at', 6)->nullable();
            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('suppliers')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->string('reference', 255)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('corrects_document_id')
                ->nullable()
                ->constrained('inventory_documents')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->text('correction_reason')->nullable();
            $table->dateTime('deleted_at', 6)->nullable();
            $table->timestamps();

            $table->unique('document_number', 'inventory_documents_document_number_unique');
            $table->index('document_type', 'inventory_documents_document_type_index');
            $table->index('status', 'inventory_documents_status_index');
            $table->index('document_date', 'inventory_documents_document_date_index');
        });

        DB::statement("ALTER TABLE `inventory_documents` ADD CONSTRAINT `inventory_documents_document_type_check` CHECK (`document_type` IN ('inbound','outbound','transfer','opening_balance','adjustment','reversal'))");
        DB::statement("ALTER TABLE `inventory_documents` ADD CONSTRAINT `inventory_documents_status_check` CHECK (`status` IN ('draft','posted'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_documents');
    }
};
