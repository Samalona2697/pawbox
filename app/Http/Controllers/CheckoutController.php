<?php

namespace App\Http\Controllers;

use App\Services\Cart;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function show(Request $request)
    {
        $summary = $this->cart->summary();

        if ($summary->isEmpty()) {
            return redirect()->route('cart.show')->with('status', 'Keranjang masih kosong.');
        }

        return view('checkout.show', ['cart' => $summary, 'user' => $request->user()]);
    }

    public function shipping(Request $request)
    {
        $this->cart->setShipping((string) $request->input('method'));

        return back();
    }

    public function store(Request $request, OrderService $orders)
    {
        $summary = $this->cart->summary();

        if ($summary->isEmpty()) {
            return redirect()->route('cart.show');
        }

        $recipient = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ], [], ['name' => 'nama penerima', 'phone' => 'nomor handphone', 'address' => 'alamat']);

        // Simpan sebagai alamat default user kalau belum punya.
        $user = $request->user();
        if (! $user->address) {
            $user->update(['address' => $recipient['address'], 'phone' => $user->phone ?: $recipient['phone']]);
        }

        $order = $orders->place($user, $summary, $recipient);
        $this->cart->clear();

        return redirect()->route('payment.show', $order);
    }
}
