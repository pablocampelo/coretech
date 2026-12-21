<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class MainController extends Controller
{
    public function inicio()
    {
        $categorias = Categoria::orderBy('id')->get();

        return view('inicio', compact('categorias'));
    }

    public function nosotros()
    {
        return view('nosotros');
    }

    public function contacto()
    {
        return view('contacto');
    }
}
