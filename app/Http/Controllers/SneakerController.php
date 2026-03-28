<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sneaker;
use Illuminate\Support\Facades\Storage;

class SneakerController extends Controller
{
    public function index()
    {
        $sneakers = Sneaker::latest()->get();
        return view('sneakers.index', compact('sneakers'));
    }

    public function category($categoria)
    {
        $map = [
            'hombres' => 'Hombres',
            'mujeres' => 'Mujeres',
            'ninos'   => 'Niños',
        ];

        $categoriaReal = $map[strtolower($categoria)] ?? ucfirst($categoria);
        $sneakers = Sneaker::where('categoria', $categoriaReal)->get();

        return view('sneakers.category', compact('sneakers'))
               ->with('categoria', $categoriaReal);
    }

    public function search(Request $request)
    {
        $query     = $request->input('q');
        $categoria = $request->input('categoria');

        $sneakers = Sneaker::where(function($q) use ($query) {
                        $q->where('nombre', 'like', "%$query%")
                          ->orWhere('marca', 'like', "%$query%");
                    })
                    ->when($categoria, fn($q) => $q->where('categoria', $categoria))
                    ->get();

        return view('sneakers.search', compact('sneakers', 'query'));
    }

    public function create()
    {
        return view('sneakers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'marca'       => 'required|string|max:255',
            'categoria'   => 'required|string',
            'precio'      => 'required|numeric',
            'stock'       => 'nullable|integer',
            'talla'       => 'nullable|string',
            'color'       => 'nullable|string',
            'imagen'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'descripcion' => 'nullable|string',
        ]);

        $datos = $request->only(['nombre', 'marca', 'categoria', 'precio', 'talla', 'descripcion']);

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('sneakers', 'public');
        }

        Sneaker::create($datos);

        return redirect()->route('home')->with('success', '¡Tenis agregado correctamente!');
    }

    public function edit(Sneaker $sneaker)
    {
        return view('sneakers.edit', compact('sneaker'));
    }

    public function update(Request $request, Sneaker $sneaker)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'marca'       => 'required|string|max:255',
            'categoria'   => 'required|string',
            'precio'      => 'required|numeric',
            'stock'       => 'nullable|integer',
            'talla'       => 'nullable|string',
            'color'       => 'nullable|string',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'descripcion' => 'nullable|string',
        ]);

        $datos = $request->only(['nombre', 'marca', 'categoria', 'precio', 'talla', 'descripcion']);

        if ($request->hasFile('imagen')) {
            if ($sneaker->imagen) {
                Storage::disk('public')->delete($sneaker->imagen);
            }
            $datos['imagen'] = $request->file('imagen')->store('sneakers', 'public');
        }

        $sneaker->update($datos);

        return redirect()->route('home')->with('success', '¡Tenis actualizado!');
    }

    public function destroy(Sneaker $sneaker)
    {
        if ($sneaker->imagen) {
            Storage::disk('public')->delete($sneaker->imagen);
        }

        $sneaker->delete();

        return redirect()->route('home')->with('success', '¡Tenis eliminado!');
    }
}