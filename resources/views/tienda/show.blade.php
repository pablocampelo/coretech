@extends('layouts.coretech')

@section('title', $producto->nombre)

@section('content')

{{-- Mensajes del carrito --}}

@if (session('success'))

<div class="alert alert-success alert-dismissible fade show"
    role="alert">

    {{ session('success') }}

    <button type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Cerrar">
    </button>

</div>

@endif

@if (session('error'))

<div class="alert alert-danger alert-dismissible fade show"
    role="alert">

    {{ session('error') }}

    <button type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Cerrar">
    </button>

</div>

@endif

{{-- Ruta de navegación --}}

<nav aria-label="breadcrumb" class="mb-4">

    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="{{ route('inicio') }}">Inicio</a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route('tienda') }}">Tienda</a>
        </li>

        <li class="breadcrumb-item active text-light"
            aria-current="page">

            {{ $producto->nombre }}

        </li>

    </ol>

</nav>

{{-- Ficha individual del producto --}}

<div class="card bg-dark text-light border-secondary">

    <div class="card-body p-4">

        <div class="row g-5">

            {{-- Imagen del producto --}}

            <div class="col-12 col-lg-6">

                <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                    class="img-fluid producto-detalle-imagen"
                    alt="{{ $producto->nombre }}">

            </div>

            {{-- Información del producto --}}

            <div class="col-12 col-lg-6">

                <span class="text-info">

                    {{ $producto->categoria->nombre }}

                </span>

                <h1 class="fw-bold mt-2 mb-3">

                    {{ $producto->nombre }}

                </h1>

                <p class="text-secondary">

                    Marca: {{ $producto->marca }}

                </p>

                <hr class="border-secondary">

                <h2 class="text-primary fw-bold mb-4">

                    {{ number_format($producto->precio, 2, ',', '.') }} €

                </h2>

                {{-- Disponibilidad y unidades --}}

                <div class="mb-4">

                    <span class="badge bg-{{ $producto->colorStock() }} fs-6">

                        {{ $producto->estadoStock() }}

                    </span>

                    @if ($producto->disponible())

                    <p class="text-secondary mt-2 mb-0">

                        {{ $producto->stock }} unidades disponibles

                    </p>

                    @else

                    <p class="text-danger mt-2 mb-0">

                        Actualmente no hay unidades disponibles.

                    </p>

                    @endif

                </div>

                <h5 class="fw-bold">

                    Descripción del producto

                </h5>

                <p class="mb-4">

                    {{ $producto->descripcion }}

                </p>

                <hr class="border-secondary">

                {{-- Información adicional --}}

                <h5 class="fw-bold mb-3">

                    Información del producto

                </h5>

                <table class="table table-dark table-bordered">

                    <tbody>

                        <tr>
                            <th>Referencia</th>
                            <td>CT-{{ $producto->id }}</td>
                        </tr>

                        <tr>
                            <th>Marca</th>
                            <td>{{ $producto->marca }}</td>
                        </tr>

                        <tr>
                            <th>Categoría</th>
                            <td>{{ $producto->categoria->nombre }}</td>
                        </tr>

                    </tbody>

                </table>

                {{-- Acciones del producto --}}

                <div class="d-grid gap-3 mt-4">

                    @if ($producto->disponible())

                    <form action="{{ route('carrito.agregar', $producto) }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label for="cantidad" class="form-label">

                                Cantidad

                            </label>

                            <input type="number"
                                name="cantidad"
                                id="cantidad"
                                class="form-control @error('cantidad') is-invalid @enderror"
                                value="{{ old('cantidad', 1) }}"
                                min="1"
                                max="{{ $producto->stock }}"
                                step="1"
                                required>

                            @error('cantidad')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                        <button type="submit"
                            class="btn btn-primary btn-lg w-100">

                            Añadir al carrito

                        </button>

                    </form>

                    @else

                    <button class="btn btn-secondary btn-lg" disabled>

                        Producto agotado

                    </button>

                    @endif

                    <a href="{{ route('carrito.index') }}"
                        class="btn btn-outline-primary">

                        Ver mi carrito

                    </a>

                    <a href="{{ route('tienda') }}"
                        class="btn btn-outline-light">

                        Volver al catálogo

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
