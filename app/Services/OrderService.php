<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Notifications\PawBoxUpdate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(private SubscriptionService $subscriptions) {}

    /**
     * Membuat order berstatus "menunggu pembayaran" dari isi keranjang.
     */
    public function place(User $user, CartSummary $cart, array $recipient): Order
    {
        if ($cart->isEmpty()) {
            throw new RuntimeException('Keranjang masih kosong.');
        }

        return DB::transaction(function () use ($user, $cart, $recipient) {
            $order = Order::create([
                'code' => $this->newCode(),
                'user_id' => $user->id,
                'package_id' => $cart->package?->id,
                'duration_months' => $cart->package ? $cart->months : null,
                'subtotal' => $cart->subtotal,
                'duration_discount' => $cart->durationDiscount,
                'voucher_code' => $cart->hasVoucherApplied() ? $cart->voucher->code : null,
                'voucher_discount' => $cart->voucherDiscount,
                'tax' => $cart->tax,
                'shipping_method' => $cart->shippingMethod,
                'shipping_cost' => $cart->shippingCost,
                'total' => $cart->total,
                'recipient_name' => $recipient['name'],
                'recipient_phone' => $recipient['phone'],
                'shipping_address' => $recipient['address'],
                'status' => Order::PENDING,
            ]);

            if ($cart->package) {
                $order->items()->create([
                    'type' => 'package',
                    'package_id' => $cart->package->id,
                    'name' => "{$cart->package->fullName()} ({$cart->months} Bulan)",
                    'unit_price' => $cart->package->price,
                    'quantity' => $cart->months,
                    'line_total' => $cart->packageTotal,
                ]);
            }

            foreach ($cart->lines as $line) {
                $order->items()->create([
                    'type' => 'addon',
                    'product_id' => $line->product->id,
                    'name' => $line->product->name,
                    'unit_price' => $line->product->price,
                    'quantity' => $line->quantity,
                    'line_total' => $line->total,
                ]);
            }

            return $order;
        });
    }

    /**
     * Dipanggil saat pembayaran terkonfirmasi (oleh simulator sekarang,
     * nanti oleh webhook payment gateway). Aman dipanggil berulang kali.
     */
    public function markAsPaid(Order $order, string $method, ?string $reference = null): Order
    {
        return DB::transaction(function () use ($order, $method, $reference) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->isPaid()) {
                return $order;
            }

            $order->update([
                'status' => Order::PAID,
                'payment_method' => $method,
                'payment_reference' => $reference,
                'paid_at' => now(),
            ]);

            $this->subscriptions->activateFromOrder($order);

            $order->user->notify(new PawBoxUpdate(
                'Pembayaran berhasil',
                "Pembayaran pesanan {$order->code} sudah kami terima. Box kamu sedang disiapkan!",
                route('subscriptions.index'),
            ));

            return $order;
        });
    }

    private function newCode(): string
    {
        do {
            $code = 'PBX-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
