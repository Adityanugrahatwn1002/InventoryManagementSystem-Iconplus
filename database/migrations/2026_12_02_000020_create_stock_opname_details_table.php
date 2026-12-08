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
        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('serial_number_id')->nullable();
            $table->unsignedBigInteger('serial_number_key')->storedAs('COALESCE(serial_number_id, 0)');
            $table->decimal('snapshot_quantity', 18, 4);
            $table->decimal('counted_quantity', 18, 4)->nullable();
            $table->decimal('variance', 18, 4)->nullable();
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('counted_by')->nullable();
            $table->timestamps();

            $table->unique(['session_id', 'item_id', 'serial_number_key'], 'stock_opname_details_session_item_serial_unique');
            $table->index('item_id', 'stock_opname_details_item_id_index');
            $table->index('serial_number_id', 'stock_opname_details_serial_number_id_index');
            $table->index('counted_by', 'stock_opname_details_counted_by_index');

            $table->foreign('session_id', 'stock_opname_details_session_id_foreign')
                ->references('id')
                ->on('stock_opname_sessions')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('item_id', 'stock_opname_details_item_id_foreign')
                ->references('id')
                ->on('items')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('serial_number_id', 'stock_opname_details_serial_number_id_foreign')
                ->references('id')
                ->on('serial_numbers')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreign('counted_by', 'stock_opname_details_counted_by_foreign')
                ->references('id')
                ->on('users')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });

        DB::statement('ALTER TABLE `stock_opname_details` ADD CONSTRAINT `stock_opname_details_quantities_non_negative_check` CHECK (`snapshot_quantity` >= 0 AND (`counted_quantity` IS NULL OR `counted_quantity` >= 0))');
        DB::statement('ALTER TABLE `stock_opname_details` ADD CONSTRAINT `stock_opname_details_variance_check` CHECK ((`counted_quantity` IS NULL AND `variance` IS NULL) OR (`counted_quantity` IS NOT NULL AND `variance` = `counted_quantity` - `snapshot_quantity`))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opname_details');
    }
};
