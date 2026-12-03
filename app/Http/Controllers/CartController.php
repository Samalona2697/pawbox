<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function show()
    {
        return view('cart.show', ['cart' => $this->cart->summary()]);
    }

    public function setPackage(Request $request, Package $package)
    {
        $months = (int) $request->input('months', 3);
        $this->cart->setPackage($package, $months);

        if ($request->input('redirect') === 'onboarding') {
            return redirect()->route('onboarding', 3);
        }

        return redirect()->route('cart.show')->with('status', "{$package->fullName()} ditambahkan ke keranjang.");
    }

    public function removePackage()
    {
        $this->cart->removePackage();

        return back()->with('status', 'Paket dihapus dari keranjang.');
    }

    public function setMonths(Request $request)
    {
        $request->validate(['months' => ['required', 'integer']]);
        $this->cart->setMonths((int) $request->input('months'));

        return back();
    }

    public function addProduct(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $this->cart->addProduct($product, max(1, (int) $request->input('quantity', 1)));

        return back()->with('status', "{$product->name} ditambahkan ke keranjang.");
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);
        $this->cart->updateProduct($product->id, (int) $request->input('quantity'));

        return back();
    }

    public function removeProduct(Product $product)
    {
        $this->cart->updateProduct($product->id, 0);

        return back();
    }

    public function applyVoucher(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code')));

        if (! Voucher::usable()->where('code', $code)->exists()) {
            return back()->withErrors(['code' => 'Kode voucher tidak valid atau sudah tidak berlaku.'])->withInput();
        }

        $this->cart->applyVoucher($code);

        return back()->with('status', "Voucher $code diterapkan.");
    }

    public function removeVoucher()
    {
        $this->cart->applyVoucher(null);

        return back();
    }
}
