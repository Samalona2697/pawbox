<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Subscription extends Model
{
    public const ACTIVE = 'active';
    public const PAUSED = 'paused';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id', 'order_id', 'package_id', 'duration_months', 'starts_on', 'ends_on', 'status',
        'recipient_name', 'recipient_phone', 'shipping_address', 'paused_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'paused_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class)->orderBy('cycle_number');
    }

    public function nextShipment(): HasOne
    {
        return $this->hasOne(Shipment::class)
            ->where('status', Shipment::SCHEDULED)
            ->oldestOfMany('scheduled_for');
    }

    public function isRunning(): bool
    {
        return in_array($this->status, [self::ACTIVE, self::PAUSED], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::ACTIVE => 'Aktif',
            self::PAUSED => 'Dijeda',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /** Contoh: "Langganan 3 bulan Happy Box Kucing" */
    public function label(): string
    {
        return "Langganan {$this->duration_months} bulan {$this->package->fullName()}";
    }
}
