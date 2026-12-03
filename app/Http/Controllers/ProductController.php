<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $pet = $request->query('hewan');
        if ($pet && ! array_key_exists($pet, config('pawbox.pets'))) {
            $pet = null;
        }

        $products = Product::active()
            ->when($pet, fn ($q) => $q->where(fn ($q) => $q->where('pet_type', $pet)->orWhereNull('pet_type')))
            ->orderBy('id')
            ->get();

        return view('products.index', compact('products', 'pet'));
    }
}
