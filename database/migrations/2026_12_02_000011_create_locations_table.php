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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('locations')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->string('code', 50);
            $table->string('name', 150);
            $table->string('type', 30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['warehouse_id', 'code'], 'locations_warehouse_id_code_unique');
        });

        DB::statement("ALTER TABLE `locations` ADD CONSTRAINT `locations_type_check` CHECK (`type` IN ('area','rack','level'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
