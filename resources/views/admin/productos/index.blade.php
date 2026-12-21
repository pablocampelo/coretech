@extends('layouts.coretech')

@section('title', 'Gestionar productos')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="fw-bold">Gestionar productos</h1>

    <a href="{{ route('admin.productos.create') }}"
        class="btn btn-primary">
        Nuevo producto
    </a>

</div>

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">

    <table class="table table-dark table-bordered align-middle">

        <thead>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($productos as $producto)

            <tr>
                <td>{{ $producto->id }}</td>

                <td>
                    <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                        alt="{{ $producto->nombre }}"
                        class="carrito-imagen">
                </td>

                <td>{{ $producto->nombre }}</td>

                <td>{{ $producto->categoria->nombre }}</td>

                <td>
                    {{ number_format($producto->precio, 2, ',', '.') }} €
                </td>

                <td>{{ $producto->stock }}</td>

                <td>

                    <div class="d-flex gap-2">

                        <a href="{{ route('admin.productos.edit', $producto) }}"
                            class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('admin.productos.destroy', $producto) }}"
                            method="POST"
                            onsubmit="return confirm('¿Eliminar este producto?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                type="submit">
                                Eliminar
                            </button>

                        </form>

                    </div>

                </td>
            </tr>

            @empty

            <tr>
                <td colspan="7" class="text-center">
                    No hay productos registrados.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<a href="{{ route('admin.index') }}"
    class="btn btn-outline-light">
    Volver al panel
</a>

@endsection
