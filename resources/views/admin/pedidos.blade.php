@extends('layouts.coretech')

@section('title', 'Gestionar pedidos')

@section('content')

<h1 class="fw-bold mb-4">Pedidos realizados</h1>

@forelse ($pedidos as $pedido)

<div class="card bg-dark text-light border-secondary mb-4">

    <div class="card-header">

        <strong>Pedido #{{ $pedido->id }}</strong>

        <span class="float-end">
            {{ $pedido->created_at->format('d/m/Y H:i') }}
        </span>

    </div>

    <div class="card-body">

        <p>
            <strong>Cliente:</strong>
            {{ $pedido->usuario->name }}
            ({{ $pedido->usuario->email }})
        </p>

        <div class="table-responsive">

            <table class="table table-dark align-middle">

                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($pedido->detalles as $detalle)

                    <tr>
                        <td>{{ $detalle->nombre_producto }}</td>
                        <td>{{ $detalle->cantidad }}</td>

                        <td>
                            {{ number_format($detalle->precio_unitario, 2, ',', '.') }} €
                        </td>

                        <td>
                            {{ number_format($detalle->precio_unitario * $detalle->cantidad, 2, ',', '.') }} €
                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <h5 class="text-end text-primary mb-0">
            Total: {{ number_format($pedido->total, 2, ',', '.') }} €
        </h5>

    </div>

</div>

@empty

<div class="alert alert-info">
    Todavía no hay pedidos registrados.
</div>

@endforelse

<a href="{{ route('admin.index') }}"
    class="btn btn-outline-light">
    Volver al panel
</a>

@endsection
