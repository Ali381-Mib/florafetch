<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()->addresses()->latest()->get();
        return view('addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'label' => 'required|string|max:50',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
        ]);

        $address = Auth::user()->addresses()->create($request->only('name', 'label', 'address_line', 'city', 'phone'));

        if ($request->boolean('is_default')) {
            Auth::user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        }

        return back()->with('status', 'Address added.');
    }

    public function destroy(Address $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        if ($address->orders()->exists()) {
            return back()->with('error', 'This address is linked to a past order and cannot be deleted.');
        }

        $address->delete();
        return back()->with('status', 'Address removed.');
    }

    public function makeDefault(Address $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);
        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);
        return back()->with('status', 'Default address updated.');
    }
}