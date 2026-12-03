<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const PENDING = 'pending_payment';
    public const PAID = 'paid';
    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'code', 'user_id', 'package_id', 'duration_months',
        'subtotal', 'duration_discount', 'voucher_code', 'voucher_discount', 'tax',
        'shipping_method', 'shipping_cost', 'total',
        'recipient_name', 'recipient_phone', 'shipping_address',
        'status', 'payment_method', 'payment_reference', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::PAID;
    }

    /** Data untuk partial "Ringkasan Pembayaran". */
    public function breakdown(): array
    {
        $lines = $this->items->map(fn ($item) => [
            $item->type === 'package' ? $item->name : "{$item->name} ({$item->quantity}x)",
            $item->line_total,
        ])->all();

        $rate = $this->duration_months ? config("pawbox.durations.{$this->duration_months}", 0) : 0;

        return \App\Services\CartSummary::rows(
            $lines, $this->subtotal, $rate, $this->duration_discount, $this->voucher_discount,
            $this->tax, $this->shipping_cost, $this->total,
        );
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::PENDING => 'Menunggu Pembayaran',
            self::PAID => 'Lunas',
            self::CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}
