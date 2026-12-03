<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rincian isi tiap paket: nama produk, jumlah, ukuran (gram/ml), foto, perkiraan nilai.
     */
    public function up(): void
    {
        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('category', 30);
            $table->string('name');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->string('size', 60)->nullable();
            $table->string('description');
            $table->string('image')->nullable();
            $table->unsignedInteger('value')->default(0);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_items');
    }
};
