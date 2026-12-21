@extends('layouts.coretech')

@section('title', 'Administración')

@section('content')

<h1 class="fw-bold mb-3">Panel de administración</h1>

<p class="text-secondary mb-4">
    Bienvenido, {{ Auth::user()->name }}.
</p>

<div class="row g-4">

    <div class="col-md-6">

        <div class="card bg-dark text-light border-secondary h-100">
            <div class="card-body">

                <h5 class="card-title">Productos</h5>

                <p class="card-text">
                    Gestiona el catálogo, los precios y las existencias.
                </p>

                <a href="{{ route('admin.productos.index') }}"
                    class="btn btn-primary">
                    Gestionar productos
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-6">

        <div class="card bg-dark text-light border-secondary h-100">
            <div class="card-body">

                <h5 class="card-title">Categorías</h5>

                <p class="card-text">
                    Organiza las categorías del catálogo.
                </p>

                <a href="{{ route('admin.categorias.index') }}"
                    class="btn btn-primary">
                    Gestionar categorías
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-6">

        <div class="card bg-dark text-light border-secondary h-100">
            <div class="card-body">

                <h5 class="card-title">Pedidos</h5>

                <p class="card-text">
                    Consulta las compras realizadas por los clientes.
                </p>

                <a href="{{ route('admin.pedidos') }}"
                    class="btn btn-primary">
                    Consultar pedidos
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-6">

        <div class="card bg-dark text-light border-secondary h-100">
            <div class="card-body">

                <h5 class="card-title">Usuarios</h5>

                <p class="card-text">
                    Consulta los usuarios registrados y sus roles.
                </p>

                <a href="{{ route('admin.usuarios') }}"
                    class="btn btn-primary">
                    Consultar usuarios
                </a>

            </div>
        </div>

    </div>

</div>

@endsection
