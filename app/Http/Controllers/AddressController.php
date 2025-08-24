<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()->addresses;
        return view('akun.addresses', compact('addresses')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'phone'       => 'required',
            'address'     => 'required',
            'city'        => 'required',
            'province'    => 'required',
            'postal_code' => 'required',
        ]);

        Address::create([
            'user_id'     => Auth::id(),
            'name'        => $request->name,
            'phone'       => $request->phone,
            'address'     => $request->address,
            'city'        => $request->city,
            'province'    => $request->province,
            'postal_code' => $request->postal_code,
        ]);

        return redirect()->route('akun.addresses')->with('status', 'Alamat berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        return view('akun.edit_alamat', compact('address'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required',
            'phone'       => 'required',
            'address'     => 'required',
            'city'        => 'required',
            'province'    => 'required',
            'postal_code' => 'required',
        ]);

        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $address->update([
            'name'        => $request->name,
            'phone'       => $request->phone,
            'address'     => $request->address,
            'city'        => $request->city,
            'province'    => $request->province,
            'postal_code' => $request->postal_code,
        ]);

        return redirect()->route('akun.addresses')->with('status', 'Alamat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $address->delete();

        return redirect()->route('akun.addresses')->with('status', 'Alamat berhasil dihapus!');
    }
}
