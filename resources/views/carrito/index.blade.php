@extends('layouts.coretech')

@section('title', 'Mi carrito')

@section('content')

<h1 class="fw-bold mb-4">Mi carrito</h1>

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

@if ($errors->any())
<div class="alert alert-danger">
    {{ $errors->first() }}
</div>
@endif

@if ($productos->isEmpty())

<div class="alert alert-info">
    Tu carrito está vacío.
</div>

@else

<div class="table-responsive">

    <table class="table table-dark table-bordered align-middle">

        <thead>
            <tr>
                <th>Imagen</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($productos as $producto)

            <tr>

                <td>
                    <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                        alt="{{ $producto->nombre }}"
                        class="carrito-imagen">
                </td>

                <td>
                    <a href="{{ route('tienda.show', $producto) }}"
                        class="text-light text-decoration-none">
                        {{ $producto->nombre }}
                    </a>
                </td>

                <td>
                    {{ number_format($producto->precio, 2, ',', '.') }} €
                </td>

                <td>

                    <form action="{{ route('carrito.actualizar', $producto) }}"
                        method="POST"
                        class="d-flex gap-2">

                        @csrf
                        @method('PATCH')

                        <input type="number"
                            name="cantidad"
                            value="{{ $carrito[$producto->id] }}"
                            min="1"
                            max="{{ $producto->stock }}"
                            class="form-control carrito-cantidad"
                            required>

                        <button type="submit"
                            class="btn btn-outline-primary btn-sm">
                            Actualizar
                        </button>

                    </form>

                </td>

                <td>
                    {{ number_format($producto->precio * $carrito[$producto->id], 2, ',', '.') }} €
                </td>

                <td>

                    <form action="{{ route('carrito.eliminar', $producto) }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="btn btn-outline-danger btn-sm">
                            Eliminar
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

    <form action="{{ route('carrito.vaciar') }}"
        method="POST">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-outline-danger">
            Vaciar carrito
        </button>

    </form>

    <div class="text-end">

        <h3>
            Total:
            <span class="text-primary">
                {{ number_format($total, 2, ',', '.') }} €
            </span>
        </h3>

        <form action="{{ route('pedidos.comprar') }}"
            method="POST">

            @csrf

            <button type="submit" class="btn btn-primary mt-3">
                Confirmar compra
            </button>

        </form>

    </div>

</div>

@endif

<a href="{{ route('tienda') }}"
    class="btn btn-outline-light mt-3">
    Continuar comprando
</a>

@endsection
