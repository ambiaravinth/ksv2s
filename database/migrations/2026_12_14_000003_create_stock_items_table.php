<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('category', 80);
            $table->decimal('quantity', 12, 3)->default(0);
            $table->string('unit', 20);
            $table->decimal('reorder_level', 12, 3)->default(0);
            $table->timestamps();

            $table->index(['category', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_items');
    }
};
