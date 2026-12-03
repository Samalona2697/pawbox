<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    public const SCHEDULED = 'scheduled';
    public const PROCESSING = 'processing';
    public const PACKED = 'packed';
    public const SHIPPED = 'shipped';
    public const DELIVERED = 'delivered';
    public const CANCELLED = 'cancelled';

    /** Urutan status pengiriman beserta judul default event tracking-nya. */
    public const FLOW = [
        self::PROCESSING => ['label' => 'Dikurasi', 'title' => 'Pesanan & Kurasi Siap Dipersiapkan', 'description' => 'Tim kurasi PawBox sedang memilih isi box terbaik untuk anabulmu.'],
        self::PACKED => ['label' => 'Dikemas', 'title' => 'Quality Check & Packed with Eco-friendly Wrap', 'description' => 'Pemeriksaan higienitas selesai. Seluruh treats disegel kedap udara dengan kemasan kraft ramah lingkungan.'],
        self::SHIPPED => ['label' => 'Dikirim', 'title' => 'Diserahkan ke Kurir & Dalam Perjalanan', 'description' => 'Paket sedang dalam perjalanan menuju alamat tujuan.'],
        self::DELIVERED => ['label' => 'Diterima', 'title' => 'Paket Diterima di Rumah Sahabat Bulu', 'description' => 'Box sudah sampai. Selamat bersenang-senang!'],
    ];

    protected $fillable = [
        'user_id', 'subscription_id', 'order_id', 'cycle_number', 'scheduled_for', 'status',
        'tracking_number', 'courier', 'recipient_name', 'recipient_phone', 'shipping_address',
        'shipped_at', 'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_for' => 'date',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderBy('occurred_at')->orderBy('id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::SCHEDULED => 'Terjadwal',
            self::CANCELLED => 'Dibatalkan',
            default => self::FLOW[$this->status]['label'] ?? ucfirst($this->status),
        };
    }

    public function title(): string
    {
        if ($this->subscription) {
            return "Box bulan ke-{$this->cycle_number} · {$this->subscription->package->fullName()}";
        }

        return 'Pengiriman produk tambahan';
    }

    /** Status berikutnya yang bisa dipilih admin. */
    public function nextStatus(): ?string
    {
        $keys = array_keys(self::FLOW);

        if ($this->status === self::SCHEDULED) {
            return $keys[0];
        }

        $index = array_search($this->status, $keys, true);

        return $index === false ? null : ($keys[$index + 1] ?? null);
    }
}
