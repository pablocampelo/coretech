@extends('layouts.coretech')

@section('title', 'Tienda')

@section('content')

<div class="mb-5">

    <h1 class="fw-bold">Catálogo de productos</h1>

    <p class="text-secondary">
        Descubre los componentes y periféricos de CoreTech.
    </p>

    <p>
        {{ $productos->total() }} productos encontrados
    </p>

</div>

{{-- Filtros del catálogo --}}

<div class="card bg-dark border-secondary mb-4">

    <div class="card-body">

        <form action="{{ route('tienda') }}" method="GET">

            <div class="row g-3 align-items-end">

                {{-- Buscador --}}

                <div class="col-12 col-lg-4">

                    <label for="buscar" class="form-label">
                        Buscar producto
                    </label>

                    <input type="search"
                        name="buscar"
                        id="buscar"
                        class="form-control"
                        placeholder="Nombre, marca o descripción..."
                        value="{{ request('buscar') }}"
                        maxlength="100">

                </div>

                {{-- Filtro por categoría --}}

                <div class="col-12 col-md-6 col-lg-3">

                    <label for="categoria" class="form-label">
                        Categoría
                    </label>

                    <select name="categoria"
                        id="categoria"
                        class="form-select">

                        <option value="">
                            Todas las categorías
                        </option>

                        @foreach ($categorias as $categoria)

                        <option value="{{ $categoria->id }}"
                            @selected(request('categoria')==$categoria->id)>

                            {{ $categoria->nombre }}

                        </option>

                        @endforeach

                    </select>

                </div>

                {{-- Ordenación --}}

                <div class="col-12 col-md-6 col-lg-3">

                    <label for="orden" class="form-label">
                        Ordenar por
                    </label>

                    <select name="orden"
                        id="orden"
                        class="form-select">

                        <option value="nombre_asc"
                            @selected(request('orden', 'nombre_asc' )==='nombre_asc' )>
                            Nombre: A-Z
                        </option>

                        <option value="nombre_desc"
                            @selected(request('orden')==='nombre_desc' )>
                            Nombre: Z-A
                        </option>

                        <option value="precio_asc"
                            @selected(request('orden')==='precio_asc' )>
                            Precio: menor a mayor
                        </option>

                        <option value="precio_desc"
                            @selected(request('orden')==='precio_desc' )>
                            Precio: mayor a menor
                        </option>

                        <option value="recientes"
                            @selected(request('orden')==='recientes' )>
                            Más recientes
                        </option>

                    </select>

                </div>

                {{-- Botón de búsqueda --}}

                <div class="col-12 col-lg-2">

                    <button type="submit"
                        class="btn btn-primary w-100">
                        Aplicar
                    </button>

                </div>

            </div>

            <div class="mt-3">

                <a href="{{ route('tienda') }}"
                    class="btn btn-outline-light btn-sm">
                    Limpiar filtros
                </a>

            </div>

            @error('categoria')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror

            @error('buscar')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror

            @error('orden')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror

        </form>

    </div>

</div>

{{-- Catálogo de productos --}}

<div class="row g-4">

    @forelse ($productos as $producto)

    <div class="col-12 col-md-6 col-lg-4">

        <div class="card bg-dark text-light border-secondary h-100">

            {{-- Imagen del producto --}}

            <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                class="card-img-top producto-imagen"
                alt="{{ $producto->nombre }}"
                loading="lazy">

            {{-- Información del producto --}}

            <div class="card-body d-flex flex-column">

                <span class="text-info small mb-2">
                    {{ $producto->categoria->nombre }}
                </span>

                <h5 class="card-title fw-bold">
                    {{ $producto->nombre }}
                </h5>

                <p class="text-secondary">
                    {{ $producto->marca }}
                </p>

                <p class="card-text">
                    {{ $producto->descripcion }}
                </p>

                {{-- Precio y acciones --}}

                <div class="mt-auto">

                    {{-- Disponibilidad del producto --}}

                    <div class="mb-3">

                        <span class="badge bg-{{ $producto->colorStock() }}">

                            {{ $producto->estadoStock() }}

                        </span>

                    </div>

                    <h4 class="text-primary fw-bold">
                        {{ number_format($producto->precio, 2, ',', '.') }} €
                    </h4>

                    <a href="{{ route('tienda.show', $producto) }}"
                        class="btn btn-primary w-100">

                        Ver producto

                    </a>

                </div>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="alert alert-info">
            No se han encontrado productos.
        </div>

    </div>

    @endforelse

</div>

{{-- Paginación --}}

@if ($productos->hasPages())

<div class="mt-5">

    {{ $productos->links() }}

</div>

@endif

@endsection
