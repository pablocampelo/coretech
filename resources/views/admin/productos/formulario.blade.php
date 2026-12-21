@extends('layouts.coretech')

@section('title', isset($producto) ? 'Editar producto' : 'Nuevo producto')

@section('content')

<h1 class="fw-bold mb-4">
    {{ isset($producto) ? 'Editar producto' : 'Nuevo producto' }}
</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card bg-dark text-light border-secondary">

    <div class="card-body p-4">

        <form action="{{ isset($producto)
            ? route('admin.productos.update', $producto)
            : route('admin.productos.store') }}"
            method="POST">

            @csrf

            @isset($producto)
            @method('PUT')
            @endisset

            <div class="mb-3">

                <label for="nombre" class="form-label">Nombre</label>

                <input type="text"
                    name="nombre"
                    id="nombre"
                    class="form-control"
                    value="{{ old('nombre', $producto->nombre ?? '') }}"
                    required>

            </div>

            <div class="mb-3">

                <label for="marca" class="form-label">Marca</label>

                <input type="text"
                    name="marca"
                    id="marca"
                    class="form-control"
                    value="{{ old('marca', $producto->marca ?? '') }}"
                    required>

            </div>

            <div class="mb-3">

                <label for="categoria_id" class="form-label">
                    Categoría
                </label>

                <select name="categoria_id"
                    id="categoria_id"
                    class="form-select"
                    required>

                    <option value="">Selecciona una categoría</option>

                    @foreach ($categorias as $categoria)

                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id', $producto->categoria_id ?? '') == $categoria->id)>

                        {{ $categoria->nombre }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label for="descripcion" class="form-label">
                    Descripción
                </label>

                <textarea name="descripcion"
                    id="descripcion"
                    class="form-control"
                    rows="4"
                    required>{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label for="precio" class="form-label">
                        Precio (€)
                    </label>

                    <input type="number"
                        name="precio"
                        id="precio"
                        class="form-control"
                        step="0.01"
                        min="0.01"
                        value="{{ old('precio', $producto->precio ?? '') }}"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label for="stock" class="form-label">Stock</label>

                    <input type="number"
                        name="stock"
                        id="stock"
                        class="form-control"
                        min="0"
                        step="1"
                        value="{{ old('stock', $producto->stock ?? 0) }}"
                        required>

                </div>

            </div>

            <div class="mb-4">

                <label for="imagen" class="form-label">
                    Nombre del archivo de imagen
                </label>

                <input type="text"
                    name="imagen"
                    id="imagen"
                    class="form-control"
                    value="{{ old('imagen', $producto->imagen ?? '') }}"
                    placeholder="producto.webp"
                    required>

                <small class="text-secondary">
                    La imagen debe estar en public/images/productos/.
                </small>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar producto
            </button>

            <a href="{{ route('admin.productos.index') }}"
                class="btn btn-outline-light">
                Cancelar
            </a>

        </form>

    </div>

</div>

@endsection
