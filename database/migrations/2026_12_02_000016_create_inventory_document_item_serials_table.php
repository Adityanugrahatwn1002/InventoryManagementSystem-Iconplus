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
        Schema::create('inventory_document_item_serials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_item_id')
                ->constrained('inventory_document_items')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('serial_number_id')
                ->constrained('serial_numbers')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['document_item_id', 'serial_number_id'], 'inventory_document_item_serials_item_serial_unique');
            $table->index('serial_number_id', 'inventory_document_item_serials_serial_number_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_document_item_serials');
    }
};
