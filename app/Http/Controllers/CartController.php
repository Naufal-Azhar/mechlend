<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Equipment;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = auth()->user()->carts()->with('equipment.category')->get();
        return view('carts.index', compact('carts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $equipment = Equipment::findOrFail($request->equipment_id);
        if ($request->quantity > $equipment->available_stock) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = Cart::firstOrNew([
            'user_id' => auth()->id(),
            'equipment_id' => $request->equipment_id,
        ]);

        $newQty = ($cart->quantity ?? 0) + $request->quantity;
        if ($newQty > $equipment->available_stock) {
            return back()->with('error', 'Jumlah di keranjang melebihi stok tersedia.');
        }

        $cart->quantity = $newQty;
        $cart->save();

        return back()->with('success', 'Alat ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($request->quantity > $cart->equipment->available_stock) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
