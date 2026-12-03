<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CATEGORIES = [
        'makanan' => 'Makanan',
        'snack' => 'Snack',
        'mainan' => 'Mainan',
        'perawatan' => 'Perawatan',
    ];

    protected $fillable = ['name', 'description', 'pet_type', 'category', 'price', 'image', 'stock', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }
}
