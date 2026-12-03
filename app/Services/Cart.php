<?php

namespace App\Services;

use App\Models\Package;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Contracts\Session\Session;

/**
 * Keranjang disimpan di session: satu paket langganan (opsional) + produk tambahan.
 */
class Cart
{
    private const KEY = 'pawbox.cart';

    public function __construct(private Session $session) {}

    private function data(): array
    {
        return $this->session->get(self::KEY, [
            'package_id' => null,
            'months' => 3,
            'items' => [],
            'voucher' => null,
            'shipping' => 'regular',
        ]);
    }

    private function save(array $data): void
    {
        $this->session->put(self::KEY, $data);
    }

    public function setPackage(Package $package, ?int $months = null): void
    {
        $data = $this->data();
        $data['package_id'] = $package->id;
        if ($months !== null) {
            $data['months'] = $this->validMonths($months);
        }
        $this->save($data);
    }

    public function removePackage(): void
    {
        $data = $this->data();
        $data['package_id'] = null;
        $this->save($data);
    }

    public function setMonths(int $months): void
    {
        $data = $this->data();
        $data['months'] = $this->validMonths($months);
        $this->save($data);
    }

    public function addProduct(Product $product, int $quantity = 1): void
    {
        $data = $this->data();
        $data['items'][$product->id] = min(99, ($data['items'][$product->id] ?? 0) + $quantity);
        $this->save($data);
    }

    public function updateProduct(int $productId, int $quantity): void
    {
        $data = $this->data();
        if ($quantity <= 0) {
            unset($data['items'][$productId]);
        } else {
            $data['items'][$productId] = min(99, $quantity);
        }
        $this->save($data);
    }

    public function applyVoucher(?string $code): void
    {
        $data = $this->data();
        $data['voucher'] = $code ? strtoupper($code) : null;
        $this->save($data);
    }

    public function setShipping(string $method): void
    {
        if (! array_key_exists($method, config('pawbox.shipping_methods'))) {
            return;
        }
        $data = $this->data();
        $data['shipping'] = $method;
        $this->save($data);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    public function count(): int
    {
        $data = $this->data();

        return ($data['package_id'] ? 1 : 0) + array_sum($data['items']);
    }

    public function summary(): CartSummary
    {
        $data = $this->data();

        $package = $data['package_id'] ? Package::active()->find($data['package_id']) : null;
        $products = Product::active()->whereIn('id', array_keys($data['items']))->get()->keyBy('id');

        $lines = [];
        foreach ($data['items'] as $id => $qty) {
            if ($product = $products->get($id)) {
                $lines[] = (object) ['product' => $product, 'quantity' => $qty, 'total' => $product->price * $qty];
            }
        }

        $voucher = $data['voucher'] ? Voucher::usable()->where('code', $data['voucher'])->first() : null;

        return new CartSummary(
            package: $package,
            months: $data['months'],
            lines: $lines,
            voucher: $voucher,
            voucherCode: $data['voucher'],
            shippingMethod: $data['shipping'],
        );
    }

    private function validMonths(int $months): int
    {
        return array_key_exists($months, config('pawbox.durations')) ? $months : 3;
    }
}
