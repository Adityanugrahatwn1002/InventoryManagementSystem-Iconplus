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
        Schema::create('serial_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->string('serial_number', 100);
            $table->string('status', 30);
            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique('serial_number', 'serial_numbers_serial_number_unique');
        });

        DB::statement("ALTER TABLE `serial_numbers` ADD CONSTRAINT `serial_numbers_status_check` CHECK (`status` IN ('registered','in_stock','issued','missing','adjusted_out'))");
        DB::statement("ALTER TABLE `serial_numbers` ADD CONSTRAINT `serial_numbers_location_invariant_check` CHECK ((`status` = 'in_stock' AND `location_id` IS NOT NULL) OR (`status` <> 'in_stock' AND `location_id` IS NULL))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serial_numbers');
    }
};
