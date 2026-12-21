<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    public function comprar()
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return back()->with('error', 'El carrito está vacío.');
        }

        DB::transaction(function () use ($carrito) {

            $pedido = Pedido::create([
                'user_id' => Auth::id(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($carrito as $id => $cantidad) {

                $producto = Producto::lockForUpdate()->find($id);

                if (!$producto || $cantidad < 1 || $producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'stock' => 'Algún producto ya no está disponible en la cantidad solicitada.',
                    ]);
                }

                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'nombre_producto' => $producto->nombre,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                ]);

                $total += round($producto->precio * 100) * $cantidad;

                $producto->decrement('stock', $cantidad);
            }

            $pedido->update([
                'total' => $total / 100,
            ]);
        }, 3);

        session()->forget('carrito');

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido realizado correctamente.');
    }

    public function index()
    {
        $pedidos = Pedido::with('detalles')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }
}
