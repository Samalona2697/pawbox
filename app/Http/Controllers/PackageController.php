<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $tiers = array_keys(config('pawbox.tiers'));
        $pets = array_keys(config('pawbox.pets'));

        $packages = Package::active()->get()
            ->sortBy(fn ($p) => array_search($p->tier, $tiers) * 100 + array_search($p->pet_type, $pets))
            ->values();

        return view('packages.index', compact('packages'));
    }

    public function pet(Request $request, string $pet)
    {
        abort_unless(array_key_exists($pet, config('pawbox.pets')), 404);

        return view('packages.pet', [
            'pet' => $pet,
            'petName' => config("pawbox.pets.$pet.name"),
            'packages' => Package::active()->where('pet_type', $pet)->orderBy('price')->get(),
            'months' => $this->months($request),
        ]);
    }

    /** Detail isi paket: foto produk, gram/ml, dan perkiraan nilai. */
    public function show(Request $request, string $pet, string $tier)
    {
        $package = Package::active()->with('contents')
            ->where('pet_type', $pet)->where('tier', $tier)
            ->firstOrFail();

        $siblings = Package::active()->where('pet_type', $pet)->orderBy('price')->get();
        $value = $package->contents->sum('value');

        return view('packages.show', [
            'package' => $package,
            'siblings' => $siblings,
            'months' => $this->months($request),
            'value' => $value,
            'saving' => max(0, $value - $package->price),
        ]);
    }

    private function months(Request $request): int
    {
        $months = (int) $request->query('bulan', 3);

        return array_key_exists($months, config('pawbox.durations')) ? $months : 3;
    }
}
