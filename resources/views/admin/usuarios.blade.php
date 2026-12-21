@extends('layouts.coretech')

@section('title', 'Usuarios registrados')

@section('content')

<h1 class="fw-bold mb-4">Usuarios registrados</h1>

<div class="table-responsive">

    <table class="table table-dark table-bordered align-middle">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo electrónico</th>
                <th>Rol</th>
                <th>Fecha de registro</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($usuarios as $usuario)

            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>

                <td>
                    <span class="badge bg-{{ $usuario->rol === 'admin' ? 'primary' : 'secondary' }}">
                        {{ ucfirst($usuario->rol) }}
                    </span>
                </td>

                <td>
                    {{ $usuario->created_at->format('d/m/Y') }}
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center">
                    No hay usuarios registrados.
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
