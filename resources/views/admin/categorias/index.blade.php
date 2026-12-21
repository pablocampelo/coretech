@extends('layouts.coretech')

@section('title', 'Gestionar categorías')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="fw-bold">Gestionar categorías</h1>

    <a href="{{ route('admin.categorias.create') }}"
        class="btn btn-primary">
        Nueva categoría
    </a>

</div>

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="table-responsive">

    <table class="table table-dark table-bordered align-middle">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Productos</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($categorias as $categoria)

            <tr>
                <td>{{ $categoria->id }}</td>

                <td>{{ $categoria->nombre }}</td>

                <td>{{ $categoria->descripcion }}</td>

                <td>{{ $categoria->productos_count }}</td>

                <td>

                    <div class="d-flex gap-2">

                        <a href="{{ route('admin.categorias.edit', $categoria) }}"
                            class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('admin.categorias.destroy', $categoria) }}"
                            method="POST"
                            onsubmit="return confirm('¿Eliminar esta categoría?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                @disabled($categoria->productos_count > 0)>
                                Eliminar
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center">
                    No hay categorías registradas.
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
