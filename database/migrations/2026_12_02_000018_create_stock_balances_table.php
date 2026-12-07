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
        Schema::create('stock_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('location_id');
            $table->decimal('quantity_on_hand', 18, 4)->default('0.0000');
            $table->unsignedBigInteger('last_movement_id')->nullable();
            $table->timestamps();

            $table->unique(['item_id', 'location_id'], 'stock_balances_item_location_unique');
            $table->index('location_id', 'stock_balances_location_id_index');
            $table->index('last_movement_id', 'stock_balances_last_movement_id_index');

            $table->foreign('item_id', 'stock_balances_item_id_foreign')
                ->references('id')
                ->on('items')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('location_id', 'stock_balances_location_id_foreign')
                ->references('id')
                ->on('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('last_movement_id', 'stock_balances_last_movement_id_foreign')
                ->references('id')
                ->on('stock_movements')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });

        DB::statement('ALTER TABLE `stock_balances` ADD CONSTRAINT `stock_balances_quantity_on_hand_non_negative_check` CHECK (`quantity_on_hand` >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_balances');
    }
};
