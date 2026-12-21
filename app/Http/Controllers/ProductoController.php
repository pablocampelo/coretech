<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'categoria' => 'nullable|integer|exists:categorias,id',
            'buscar' => 'nullable|string|max:100',
            'orden' => 'nullable|in:nombre_asc,nombre_desc,precio_asc,precio_desc,recientes',
        ]);

        $consulta = Producto::with('categoria');

        // Filtrado por categoría
        if ($request->filled('categoria')) {
            $consulta->where('categoria_id', $request->input('categoria'));
        }

        // Búsqueda de productos
        if ($request->filled('buscar')) {

            $buscar = $request->input('buscar');

            $consulta->where(function ($query) use ($buscar) {

                $query->where('nombre', 'like', '%' . $buscar . '%')
                    ->orWhere('marca', 'like', '%' . $buscar . '%')
                    ->orWhere('descripcion', 'like', '%' . $buscar . '%');
            });
        }

        // Ordenación de productos
        switch ($request->input('orden')) {

            case 'nombre_desc':
                $consulta->orderBy('nombre', 'desc');
                break;

            case 'precio_asc':
                $consulta->orderBy('precio', 'asc');
                break;

            case 'precio_desc':
                $consulta->orderBy('precio', 'desc');
                break;

            case 'recientes':
                $consulta->orderBy('created_at', 'desc');
                break;

            default:
                $consulta->orderBy('nombre', 'asc');
                break;
        }

        // Paginación
        $productos = $consulta->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $categorias = Categoria::orderBy('nombre')->get();

        return view('tienda.index', compact('productos', 'categorias'));
    }

    public function show(Producto $producto)
    {
        $producto->load('categoria');

        return view('tienda.show', compact('producto'));
    }
}
