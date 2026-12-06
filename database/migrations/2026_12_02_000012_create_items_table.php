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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 50);
            $table->string('material_number', 50);
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            $table->string('tracking_type', 30)->default('non_serialized');
            $table->decimal('minimum_stock', 18, 4)->default('0.0000');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('item_code', 'items_item_code_unique');
            $table->unique('material_number', 'items_material_number_unique');
        });

        DB::statement("ALTER TABLE `items` ADD CONSTRAINT `items_tracking_type_check` CHECK (`tracking_type` IN ('serialized','non_serialized'))");
        DB::statement('ALTER TABLE `items` ADD CONSTRAINT `items_minimum_stock_non_negative_check` CHECK (`minimum_stock` >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

