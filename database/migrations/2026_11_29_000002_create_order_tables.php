<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('duration_months')->nullable();

            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('duration_discount')->default(0);
            $table->string('voucher_code', 40)->nullable();
            $table->unsignedInteger('voucher_discount')->default(0);
            $table->unsignedInteger('tax');
            $table->string('shipping_method', 20);
            $table->unsignedInteger('shipping_cost')->default(0);
            $table->unsignedInteger('total');

            $table->string('recipient_name');
            $table->string('recipient_phone', 30);
            $table->text('shipping_address');

            // pending_payment | paid | expired | cancelled
            $table->string('status', 20)->default('pending_payment')->index();
            $table->string('payment_method', 20)->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10); // package | addon
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('line_total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
