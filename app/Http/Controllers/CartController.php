<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Cart is stored in session as: [plant_id => quantity]

    public function index()
    {
        $cart = session('cart', []);
        $plants = Plant::whereIn('id', array_keys($cart))->get();

        $items = $plants->map(function ($plant) use ($cart) {
            return [
                'plant' => $plant,
                'quantity' => $cart[$plant->id],
                'subtotal' => $plant->price * $cart[$plant->id],
            ];
        });

        $total = $items->sum('subtotal');

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Plant $plant)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$plant->id] = ($cart[$plant->id] ?? 0) + $quantity;
        session(['cart' => $cart]);

        return back()->with('status', $plant->name . ' added to cart.');
    }

    public function update(Request $request, Plant $plant)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$plant->id] = $quantity;
        session(['cart' => $cart]);

        return back()->with('status', 'Cart updated.');
    }
    public function buyNow(Request $request, Plant $plant)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$plant->id] = ($cart[$plant->id] ?? 0) + $quantity;
        session(['cart' => $cart]);

        return redirect()->route('checkout.show');
    }

    public function remove(Plant $plant)
    {
        $cart = session('cart', []);
        unset($cart[$plant->id]);
        session(['cart' => $cart]);

        return back()->with('status', 'Item removed.');
    }
}
