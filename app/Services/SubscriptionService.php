<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Shipment;
use App\Models\Subscription;
use App\Notifications\PawBoxUpdate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Mengatur siklus hidup langganan dan pengiriman box bulanan otomatis.
 *
 * Alurnya:
 *  1. Order lunas  -> activateFromOrder() membuat 1 Subscription + N Shipment
 *                     (satu per bulan, misal 3 bulan = 3 pengiriman terjadwal).
 *  2. Setiap hari  -> scheduler menjalankan processDueShipments(): pengiriman yang
 *                     jadwalnya sudah tiba otomatis masuk tahap "Dikurasi".
 *  3. Admin        -> advance() memindahkan status: Dikemas -> Dikirim (resi) -> Diterima.
 *  4. Semua box diterima -> langganan otomatis "Selesai" dan user diingatkan untuk perpanjang.
 */
class SubscriptionService
{
    public function activateFromOrder(Order $order): ?Subscription
    {
        $order->loadMissing('items', 'package', 'user');

        $addons = $order->items->where('type', 'addon');
        $recipient = [
            'recipient_name' => $order->recipient_name,
            'recipient_phone' => $order->recipient_phone,
            'shipping_address' => $order->shipping_address,
        ];

        $subscription = null;

        if ($order->package) {
            $start = today();
            $months = $order->duration_months;

            $subscription = Subscription::create($recipient + [
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'package_id' => $order->package_id,
                'duration_months' => $months,
                'starts_on' => $start,
                'ends_on' => $start->copy()->addMonthsNoOverflow($months)->subDay(),
                'status' => Subscription::ACTIVE,
            ]);

            for ($cycle = 1; $cycle <= $months; $cycle++) {
                $shipment = $subscription->shipments()->create($recipient + [
                    'user_id' => $order->user_id,
                    'order_id' => $cycle === 1 ? $order->id : null,
                    'cycle_number' => $cycle,
                    'scheduled_for' => $start->copy()->addMonthsNoOverflow($cycle - 1),
                    'status' => Shipment::SCHEDULED,
                ]);

                // Produk tambahan ikut di box pertama.
                if ($cycle === 1) {
                    $this->attachAddons($shipment, $addons);
                }
            }
        } elseif ($addons->isNotEmpty()) {
            // Hanya beli produk tambahan: selipkan di box berikutnya kalau ada langganan aktif,
            // kalau tidak ada, kirim terpisah hari ini.
            $next = Shipment::where('user_id', $order->user_id)
                ->where('status', Shipment::SCHEDULED)
                ->whereHas('subscription', fn ($q) => $q->where('status', Subscription::ACTIVE))
                ->orderBy('scheduled_for')
                ->first();

            $shipment = $next ?? Shipment::create($recipient + [
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'cycle_number' => 1,
                'scheduled_for' => today(),
                'status' => Shipment::SCHEDULED,
            ]);

            $this->attachAddons($shipment, $addons);
        }

        // Box yang jadwalnya hari ini langsung mulai diproses.
        $this->processDueShipments(userId: $order->user_id);

        return $subscription;
    }

    /**
     * Dijalankan harian oleh scheduler (lihat routes/console.php).
     */
    public function processDueShipments(?Carbon $date = null, ?int $userId = null): int
    {
        $date ??= today();

        $due = Shipment::query()
            ->where('status', Shipment::SCHEDULED)
            ->whereDate('scheduled_for', '<=', $date)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->where(fn ($q) => $q->whereNull('subscription_id')
                ->orWhereHas('subscription', fn ($s) => $s->where('status', Subscription::ACTIVE)))
            ->get();

        foreach ($due as $shipment) {
            $this->advance($shipment, Shipment::PROCESSING);
        }

        return $due->count();
    }

    /**
     * Memindahkan pengiriman ke status berikutnya + mencatat riwayat tracking.
     */
    public function advance(Shipment $shipment, string $status, ?string $description = null, ?string $trackingNumber = null, ?string $courier = null): Shipment
    {
        $step = Shipment::FLOW[$status];

        DB::transaction(function () use ($shipment, $status, $step, $description, $trackingNumber, $courier) {
            $changes = ['status' => $status];

            if ($status === Shipment::SHIPPED) {
                $changes['tracking_number'] = $trackingNumber ?: $shipment->tracking_number ?: $this->newTrackingNumber();
                $changes['courier'] = $courier ?: $shipment->courier ?: config('pawbox.courier');
                $changes['shipped_at'] = now();
            }

            if ($status === Shipment::DELIVERED) {
                $changes['delivered_at'] = now();
            }

            $shipment->update($changes);

            $shipment->events()->create([
                'status' => $status,
                'title' => $step['title'],
                'description' => $description ?: $step['description'],
                'occurred_at' => now(),
            ]);
        });

        $shipment->user->notify(new PawBoxUpdate(
            $shipment->title(),
            "Status pengiriman: {$step['title']}.",
            route('tracking.show', $shipment),
        ));

        if ($status === Shipment::DELIVERED && $shipment->subscription) {
            $this->completeIfFinished($shipment->subscription);
        }

        return $shipment;
    }

    public function pause(Subscription $subscription): void
    {
        if ($subscription->status !== Subscription::ACTIVE) {
            return;
        }

        $subscription->update(['status' => Subscription::PAUSED, 'paused_at' => now()]);
    }

    /**
     * Melanjutkan langganan: sisa box dijadwalkan ulang mulai hari ini, tiap bulan.
     */
    public function resume(Subscription $subscription): void
    {
        if ($subscription->status !== Subscription::PAUSED) {
            return;
        }

        DB::transaction(function () use ($subscription) {
            $remaining = $subscription->shipments()->where('status', Shipment::SCHEDULED)->get();
            $base = $remaining->min('scheduled_for');
            $base = $base && $base->isFuture() ? $base : today();

            foreach ($remaining->values() as $i => $shipment) {
                $shipment->update(['scheduled_for' => $base->copy()->addMonthsNoOverflow($i)]);
            }

            $last = $remaining->isNotEmpty() ? $base->copy()->addMonthsNoOverflow($remaining->count())->subDay() : $subscription->ends_on;

            $subscription->update([
                'status' => Subscription::ACTIVE,
                'paused_at' => null,
                'ends_on' => $last,
            ]);
        });

        $this->processDueShipments(userId: $subscription->user_id);
    }

    public function cancel(Subscription $subscription): void
    {
        if (! $subscription->isRunning()) {
            return;
        }

        DB::transaction(function () use ($subscription) {
            $subscription->shipments()->where('status', Shipment::SCHEDULED)->update(['status' => Shipment::CANCELLED]);
            $subscription->update(['status' => Subscription::CANCELLED, 'cancelled_at' => now()]);
        });
    }

    public function completeIfFinished(Subscription $subscription): void
    {
        $open = $subscription->shipments()
            ->whereNotIn('status', [Shipment::DELIVERED, Shipment::CANCELLED])
            ->exists();

        if ($open || ! $subscription->isRunning()) {
            return;
        }

        $subscription->update(['status' => Subscription::COMPLETED]);

        $subscription->user->notify(new PawBoxUpdate(
            'Langganan selesai',
            "Semua box {$subscription->package->fullName()} sudah diterima. Perpanjang supaya anabul tetap dapat kejutan tiap bulan!",
            route('packages.pet', $subscription->package->pet_type),
        ));
    }

    private function attachAddons(Shipment $shipment, $addons): void
    {
        foreach ($addons as $item) {
            $shipment->items()->create([
                'product_id' => $item->product_id,
                'name' => $item->name,
                'quantity' => $item->quantity,
            ]);
        }
    }

    private function newTrackingNumber(): string
    {
        do {
            $number = 'PBX-EXP-'.Str::upper(Str::random(6));
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }
}
