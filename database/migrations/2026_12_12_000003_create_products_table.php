<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('brand', 100);
            $table->string('color', 60);
            $table->text('description');
            $table->string('pack_size', 40);
            $table->decimal('price', 10, 2);
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $timestamp = now();
        $products = [
            ['name' => 'Honeycomb Flavor Chips', 'brand' => 'TKINGS', 'color' => 'Dark', 'description' => 'Crunchy chips with natural honey and spice.', 'pack_size' => '35 g', 'price' => 5, 'image_path' => 'styles/images/product/p1.png', 'sort_order' => 1],
            ['name' => 'Honeycomb Flavor Chips', 'brand' => 'TKINGS', 'color' => 'Red', 'description' => 'Crunchy chips with natural honey and spice.', 'pack_size' => '35 g', 'price' => 5, 'image_path' => 'styles/images/product/p2.png', 'sort_order' => 2],
            ['name' => 'Honeycomb Flavor Chips', 'brand' => 'TKINGS', 'color' => 'Blue', 'description' => 'Crunchy chips with natural honey and spice.', 'pack_size' => '35 g', 'price' => 5, 'image_path' => 'styles/images/product/p3.png', 'sort_order' => 3],
            ['name' => 'Honeycomb Flavor Chips', 'brand' => 'TKINGS', 'color' => 'Green', 'description' => 'Crunchy chips with natural honey and spice.', 'pack_size' => '35 g', 'price' => 5, 'image_path' => 'styles/images/product/p4.png', 'sort_order' => 4],
            ['name' => 'Honeycomb Flavor Chips', 'brand' => 'TKINGS', 'color' => 'Golden', 'description' => 'Crunchy chips with natural honey and spice.', 'pack_size' => '35 g', 'price' => 5, 'image_path' => 'styles/images/product/p5.png', 'sort_order' => 5],
        ];

        foreach ($products as &$product) {
            $product['is_active'] = true;
            $product['created_at'] = $timestamp;
            $product['updated_at'] = $timestamp;
        }
        unset($product);

        DB::table('products')->insert($products);
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
