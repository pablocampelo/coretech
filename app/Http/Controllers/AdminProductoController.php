<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')
            ->orderBy('nombre')
            ->get();

        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('admin.productos.formulario', compact('categorias'));
    }

    public function store(Request $request)
    {
        Producto::create($this->validar($request));

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view(
            'admin.productos.formulario',
            compact('producto', 'categorias')
        );
    }

    public function update(Request $request, Producto $producto)
    {
        $producto->update($this->validar($request));

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => 'required|string|max:255',
            'marca' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria_id' => 'required|exists:categorias,id',
            'precio' => 'required|numeric|min:0.01|max:999999.99|decimal:0,2',
            'stock' => 'required|integer|min:0|max:999999',
            'imagen' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9_-]+\.(webp|jpg|jpeg|png)$/',
            ],
        ]);
    }
}
