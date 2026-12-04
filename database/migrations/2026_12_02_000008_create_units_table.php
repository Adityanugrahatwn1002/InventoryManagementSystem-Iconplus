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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20);
            $table->string('name', 100);
            $table->unsignedTinyInteger('precision');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('code', 'units_code_unique');
        });

        DB::statement('ALTER TABLE `units` ADD CONSTRAINT `units_precision_range_check` CHECK (`precision` >= 0 AND `precision` <= 4)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
