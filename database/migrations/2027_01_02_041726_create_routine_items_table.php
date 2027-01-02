<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routine_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('routine_id')
                  ->constrained('routines')
                  ->cascadeOnDelete();

            $table->foreignId('shelf_item_id')
                  ->constrained('shelf_items')
                  ->cascadeOnDelete();

            $table->unsignedSmallInteger('step_order');

            $table->unique(['routine_id', 'shelf_item_id']);
            $table->unique(['routine_id', 'step_order']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routine_items');
    }
};