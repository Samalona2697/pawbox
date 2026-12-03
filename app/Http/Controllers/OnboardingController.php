<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\Cart;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show(Request $request, Cart $cart, string $step)
    {
        $pet = $request->query('pet', session('onboarding.pet', 'kucing'));
        if (! array_key_exists($pet, config('pawbox.pets'))) {
            $pet = 'kucing';
        }
        session(['onboarding.pet' => $pet]);

        return view("onboarding.step{$step}", [
            'step' => (int) $step,
            'pet' => $pet,
            'packages' => Package::active()->where('pet_type', $pet)->orderBy('price')->get(),
            'cart' => $cart->summary(),
        ]);
    }

    public function skip(Request $request)
    {
        $request->user()->forceFill(['onboarded_at' => now()])->save();

        return redirect()->route('home');
    }
}
