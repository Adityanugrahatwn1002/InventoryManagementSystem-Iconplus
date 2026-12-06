<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_document_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')
                ->constrained('inventory_documents')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->unsignedInteger('line_no');
            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('source_location_id')
                ->nullable()
                ->constrained('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('destination_location_id')
                ->nullable()
                ->constrained('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->decimal('quantity', 18, 4);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['document_id', 'line_no'], 'inventory_document_items_document_id_line_no_unique');
            $table->index('item_id', 'inventory_document_items_item_id_index');
            $table->index('unit_id', 'inventory_document_items_unit_id_index');
            $table->index('source_location_id', 'inventory_document_items_source_location_id_index');
            $table->index('destination_location_id', 'inventory_document_items_destination_location_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_document_items');
    }
};
