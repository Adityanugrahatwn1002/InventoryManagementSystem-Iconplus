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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('location_id');
            $table->unsignedBigInteger('serial_number_id')->nullable();
            $table->string('movement_type', 30);
            $table->decimal('quantity_delta', 18, 4);
            $table->dateTime('occurred_at', 6);
            $table->unsignedBigInteger('actor_id');
            $table->timestamp('created_at')->nullable();

            $table->index('document_id', 'stock_movements_document_id_index');
            $table->index('item_id', 'stock_movements_item_id_index');
            $table->index('location_id', 'stock_movements_location_id_index');
            $table->index('serial_number_id', 'stock_movements_serial_number_id_index');
            $table->index('actor_id', 'stock_movements_actor_id_index');
            $table->index('movement_type', 'stock_movements_movement_type_index');
            $table->index('occurred_at', 'stock_movements_occurred_at_index');

            $table->foreign('document_id', 'stock_movements_document_id_foreign')
                ->references('id')
                ->on('inventory_documents')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('item_id', 'stock_movements_item_id_foreign')
                ->references('id')
                ->on('items')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('location_id', 'stock_movements_location_id_foreign')
                ->references('id')
                ->on('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('serial_number_id', 'stock_movements_serial_number_id_foreign')
                ->references('id')
                ->on('serial_numbers')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('actor_id', 'stock_movements_actor_id_foreign')
                ->references('id')
                ->on('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });

        DB::statement("ALTER TABLE `stock_movements` ADD CONSTRAINT `stock_movements_movement_type_check` CHECK (`movement_type` IN ('INBOUND','OUTBOUND','TRANSFER_OUT','TRANSFER_IN','OPENING_BALANCE','ADJUSTMENT','REVERSAL'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
