<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name', 150);
            $table->string('tagline', 255);
            $table->string('announcement', 255);
            $table->string('hero_eyebrow', 120);
            $table->string('hero_title', 120);
            $table->string('hero_highlight', 120);
            $table->text('hero_description');
            $table->string('logo_path')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('site_settings')->insert([
            'store_name' => "Kavin's V2 Samayal",
            'tagline' => 'Traditional flavours, homemade with love.',
            'announcement' => 'A taste of tradition, made with love',
            'hero_eyebrow' => 'From our kitchen to yours',
            'hero_title' => 'A little spice.',
            'hero_highlight' => 'A lot of tradition.',
            'hero_description' => 'Bringing you the authentic flavours of Tamil Nadu with homemade masalas, carefully crafted with love.',
            'logo_path' => null,
            'hero_image_path' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
