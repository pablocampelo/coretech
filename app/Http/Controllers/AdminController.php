<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function pedidos()
    {
        $pedidos = Pedido::with(['usuario', 'detalles'])
            ->latest()
            ->get();

        return view('admin.pedidos', compact('pedidos'));
    }

    public function usuarios()
    {
        $usuarios = User::orderBy('name')->get();;

        return view('admin.usuarios', compact('usuarios'));
    }
}
