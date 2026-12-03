<?php

namespace App\Services;

use App\Models\Package;
use App\Models\Voucher;

/**
 * Hasil hitung keranjang. Semua angka dalam Rupiah (integer).
 */
class CartSummary
{
    public int $packageTotal = 0;
    public int $durationRate = 0;
    public int $durationDiscount = 0;
    public int $addonsTotal = 0;
    public int $subtotal = 0;
    public int $voucherDiscount = 0;
    public ?string $voucherError = null;
    public int $tax = 0;
    public int $shippingCost = 0;
    public int $total = 0;

    /** @param array<int, object{product: \App\Models\Product, quantity: int, total: int}> $lines */
    public function __construct(
        public ?Package $package,
        public int $months,
        public array $lines,
        public ?Voucher $voucher,
        public ?string $voucherCode,
        public string $shippingMethod,
    ) {
        if ($package) {
            $this->packageTotal = $package->price * $months;
            $this->durationRate = config("pawbox.durations.$months", 0);
            $this->durationDiscount = (int) round($this->packageTotal * $this->durationRate / 100);
        }

        $this->addonsTotal = array_sum(array_map(fn ($line) => $line->total, $lines));
        $this->subtotal = $this->packageTotal + $this->addonsTotal;

        $afterDuration = $this->subtotal - $this->durationDiscount;

        if ($voucherCode && ! $voucher) {
            $this->voucherError = 'Kode voucher tidak valid atau sudah tidak berlaku.';
        } elseif ($voucher && $this->subtotal < $voucher->min_subtotal) {
            $this->voucherError = 'Belanja minimal Rp '.number_format($voucher->min_subtotal, 0, ',', '.').' untuk voucher ini.';
        } elseif ($voucher) {
            $this->voucherDiscount = min($voucher->discount_amount, $afterDuration);
        }

        $taxable = $afterDuration - $this->voucherDiscount;
        $this->tax = (int) round($taxable * config('pawbox.tax_rate'));
        $this->shippingCost = config("pawbox.shipping_methods.$shippingMethod.cost", 0);
        $this->total = $taxable + $this->tax + $this->shippingCost;
    }

    public function isEmpty(): bool
    {
        return ! $this->package && empty($this->lines);
    }

    public function hasVoucherApplied(): bool
    {
        return $this->voucherDiscount > 0;
    }

    /** Data untuk partial "Ringkasan Pembayaran". */
    public function breakdown(): array
    {
        $lines = [];
        if ($this->package) {
            $lines[] = ["{$this->package->fullName()} ({$this->months} Bulan)", $this->packageTotal];
        }
        foreach ($this->lines as $line) {
            $lines[] = ["{$line->product->name} ({$line->quantity}x)", $line->total];
        }

        return self::rows($lines, $this->subtotal, $this->durationRate, $this->durationDiscount, $this->voucherDiscount, $this->tax, $this->shippingCost, $this->total);
    }

    public static function rows(array $lines, int $subtotal, int $durationRate, int $durationDiscount, int $voucherDiscount, int $tax, int $shipping, int $total): array
    {
        $rows = [['Subtotal produk', $subtotal]];
        if ($durationDiscount > 0) {
            $rows[] = ["Hemat Langganan ({$durationRate}%)", -$durationDiscount];
        }
        if ($voucherDiscount > 0) {
            $rows[] = ['Diskon Voucher', -$voucherDiscount];
        }
        $rows[] = ['Tax '.(int) round(config('pawbox.tax_rate') * 100).'%', $tax];
        $rows[] = ['Ongkos Kirim', $shipping > 0 ? $shipping : 'Gratis'];

        return ['lines' => $lines, 'rows' => $rows, 'total' => $total];
    }
}
