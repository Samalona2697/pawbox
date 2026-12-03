<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = ['pet_type', 'tier', 'name', 'price', 'description', 'items', 'is_featured', 'is_active'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function petName(): string
    {
        return config("pawbox.pets.{$this->pet_type}.name", ucfirst($this->pet_type));
    }

    public function badge(): string
    {
        return config("pawbox.tiers.{$this->tier}.badge", '');
    }

    /** Contoh: "Happy Box Kucing" */
    public function fullName(): string
    {
        return "{$this->name} {$this->petName()}";
    }

    public function itemsText(): string
    {
        return implode(', ', $this->items);
    }

    /** Rincian isi paket (nama produk, gram/ml, foto). */
    public function contents(): HasMany
    {
        return $this->hasMany(PackageItem::class)->orderBy('sort');
    }

    /**
     * Harga untuk lama langganan tertentu: harga/bulan × bulan, dikurangi diskon durasi.
     *
     * @return array{months: int, rate: int, gross: int, discount: int, net: int}
     */
    public function totalFor(int $months): array
    {
        $rate = (int) config("pawbox.durations.$months", 0);
        $gross = $this->price * $months;
        $discount = (int) round($gross * $rate / 100);

        return ['months' => $months, 'rate' => $rate, 'gross' => $gross, 'discount' => $discount, 'net' => $gross - $discount];
    }
}
