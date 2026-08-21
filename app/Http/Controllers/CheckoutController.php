<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        $plants = Plant::whereIn('id', array_keys($cart))->get();
        $total = $plants->sum(fn ($p) => $p->price * $cart[$p->id]);
        $addresses = Auth::user()->addresses;

        return view('cart.checkout', compact('plants', 'cart', 'total', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address_id' => 'required_without:new_address_line|nullable|exists:addresses,id',
            'new_name' => 'required_with:new_address_line|nullable|string',
            'new_address_line' => 'required_without:address_id|nullable|string',
            'new_city' => 'required_with:new_address_line|nullable|string',
            'new_phone' => 'required_with:new_address_line|nullable|string',
            'instructions' => 'nullable|string',
            'payment_method' => 'required|in:cod,jazzcash,easypaisa,card',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $addressId = $request->address_id;
        if (!$addressId) {
            $address = Address::create([
            'user_id' => Auth::id(),
            'name' => $request->new_name,
            'label' => 'Delivery',
            'address_line' => $request->new_address_line,
            'city' => $request->new_city,
            'phone' => $request->new_phone,
]);
            $addressId = $address->id;
        }

        $plants = Plant::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $total = $plants->sum(fn ($p) => $p->price * $cart[$p->id]);

        $order = DB::transaction(function () use ($cart, $plants, $addressId, $total, $request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'address_id' => $addressId,
                'total' => $total,
                'status' => 'order_confirmed',
                'payment_method' => $request->payment_method,
                'delivery_date' => Carbon::now()->addDays(3),
                'instructions' => $request->instructions,
            ]);

            foreach ($cart as $plantId => $quantity) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'plant_id' => $plantId,
                    'quantity' => $quantity,
                    'price' => $plants[$plantId]->price,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.confirmation', $order)->with('status', 'Order placed! Pay cash on delivery.');
    }
}