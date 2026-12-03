<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Voucher;
use App\Services\Cart;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function home(Request $request)
    {
        $user = $request->user();

        return view('home', [
            'user' => $user,
            'minPrice' => Package::active()->whereIn('pet_type', ['kucing', 'anjing'])->min('price'),
            'subscription' => $user->currentSubscription()->with('package', 'nextShipment')->first(),
        ]);
    }

    public function promo(Cart $cart)
    {
        return view('promo', [
            'vouchers' => Voucher::usable()->orderByDesc('discount_amount')->get(),
            'cart' => $cart->summary(),
        ]);
    }
}
