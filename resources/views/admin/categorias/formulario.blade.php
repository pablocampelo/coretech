@extends('layouts.coretech')

@section('title', isset($categoria) ? 'Editar categoría' : 'Nueva categoría')

@section('content')

<h1 class="fw-bold mb-4">
    {{ isset($categoria) ? 'Editar categoría' : 'Nueva categoría' }}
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

        <form action="{{ isset($categoria)
            ? route('admin.categorias.update', $categoria)
            : route('admin.categorias.store') }}"
            method="POST">

            @csrf

            @isset($categoria)
            @method('PUT')
            @endisset

            <div class="mb-3">

                <label for="nombre" class="form-label">
                    Nombre
                </label>

                <input type="text"
                    name="nombre"
                    id="nombre"
                    class="form-control"
                    value="{{ old('nombre', $categoria->nombre ?? '') }}"
                    required>

            </div>

            <div class="mb-4">

                <label for="descripcion" class="form-label">
                    Descripción
                </label>

                <textarea name="descripcion"
                    id="descripcion"
                    class="form-control"
                    rows="4"
                    required>{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar categoría
            </button>

            <a href="{{ route('admin.categorias.index') }}"
                class="btn btn-outline-light">
                Cancelar
            </a>

        </form>

    </div>

</div>

@endsection
