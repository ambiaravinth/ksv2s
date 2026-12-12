<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender', 32)->nullable();
            $table->string('mobile', 16)->nullable();
            $table->string('alternate_mobile', 16)->nullable();
            $table->text('address')->nullable();
            $table->string('landmark')->nullable();
            $table->string('pincode', 12)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'mobile',
                'alternate_mobile',
                'address',
                'landmark',
                'pincode',
                'latitude',
                'longitude',
            ]);
        });
    }
};
