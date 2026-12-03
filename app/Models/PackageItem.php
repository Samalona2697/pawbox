<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageItem extends Model
{
    public const CATEGORIES = [
        'makanan' => 'Makanan Utama',
        'snack' => 'Snack',
        'snack_premium' => 'Snack Premium',
        'treat' => 'Treat',
        'mainan' => 'Mainan',
        'dekorasi' => 'Dekorasi',
        'pet_care' => 'Pet Care',
        'grooming' => 'Grooming',
        'aquarium_care' => 'Aquarium Care',
        'surprise' => 'Surprise Item',
    ];

    protected $fillable = ['package_id', 'category', 'name', 'quantity', 'size', 'description', 'image', 'value', 'sort'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function imageUrl(): string
    {
        return asset($this->image ?: 'images/products/surprise-box.svg');
    }
}
