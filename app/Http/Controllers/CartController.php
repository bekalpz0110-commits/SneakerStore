<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sneaker;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['precio'] * $item['cantidad']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Sneaker $sneaker)
    {
        $cart = session()->get('cart', []);
        $id   = $sneaker->id;

        if (isset($cart[$id])) {
            $cart[$id]['cantidad']++;
        } else {
            $cart[$id] = [
                'nombre'   => $sneaker->nombre,
                'marca'    => $sneaker->marca,
                'precio'   => $sneaker->precio,
                'imagen'   => $sneaker->imagen,
                'talla'    => $sneaker->talla,
                'cantidad' => 1,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', '¡Tenis agregado al carrito! 🛒');
    }

    public function remove($sneakerId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$sneakerId]);
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Carrito vaciado.');
    }
}