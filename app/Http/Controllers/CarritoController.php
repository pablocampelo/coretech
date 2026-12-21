<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Recuperar el carrito de la sesión
    private function obtenerCarrito(): array
    {
        return session()->get('carrito', []);
    }

    // Guardar el carrito en la sesión
    private function guardarCarrito(array $carrito): void
    {
        session()->put('carrito', $carrito);
    }

    // Mostrar el carrito
    public function index()
    {
        $carrito = $this->obtenerCarrito();

        $productos = Producto::whereIn('id', array_keys($carrito))->get();

        $total = 0;

        foreach ($productos as $producto) {
            $total += round($producto->precio * 100) * $carrito[$producto->id];
        }

        $total = $total / 100;

        return view('carrito.index', compact('carrito', 'productos', 'total'));
    }

    // Añadir un producto al carrito
    public function agregar(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'cantidad' => 'required|integer|min:1|max:' . $producto->stock,
        ]);

        $carrito = $this->obtenerCarrito();

        $cantidadActual = $carrito[$producto->id] ?? 0;

        $cantidadTotal = $cantidadActual + (int) $datos['cantidad'];

        // Comprobar el stock acumulado
        if ($cantidadTotal > $producto->stock) {

            return back()->with(
                'error',
                'No hay suficientes unidades disponibles.'
            );
        }

        // Añadir o actualizar el producto
        $carrito[$producto->id] = $cantidadTotal;

        $this->guardarCarrito($carrito);

        return back()->with(
            'success',
            'Producto añadido correctamente al carrito.'
        );
    }

    // Actualizar cantidad
    public function actualizar(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'cantidad' => 'required|integer|min:1|max:' . $producto->stock,
        ]);

        $carrito = $this->obtenerCarrito();

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id] = (int) $datos['cantidad'];

            $this->guardarCarrito($carrito);
        }

        return back()->with('success', 'Carrito actualizado.');
    }

    // Eliminar producto
    public function eliminar(Producto $producto)
    {
        $carrito = $this->obtenerCarrito();

        unset($carrito[$producto->id]);

        $this->guardarCarrito($carrito);

        return back()->with('success', 'Producto eliminado.');
    }

    // Vaciar carrito
    public function vaciar()
    {
        session()->forget('carrito');

        return back()->with('success', 'Carrito vaciado.');
    }
}
