<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('pet_type', 20)->index();
            $table->string('tier', 20);
            $table->string('name');
            $table->unsignedInteger('price');
            $table->string('description');
            $table->json('items');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['pet_type', 'tier']);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description');
            $table->string('pet_type', 20)->nullable()->index();
            $table->string('category', 30);
            $table->unsignedInteger('price');
            $table->string('image')->nullable();
            $table->unsignedInteger('stock')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('description');
            $table->unsignedInteger('discount_amount');
            $table->unsignedInteger('min_subtotal')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('packages');
    }
};
