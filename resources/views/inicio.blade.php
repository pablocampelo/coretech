@extends('layouts.coretech')

@section('title', 'Inicio')

@section('content')

<!-- Presentación principal -->
<section class="bg-black border border-secondary rounded-4 p-4 p-md-5 mb-5">

    <div class="row align-items-center">

        <div class="col-lg-7">

            <p class="text-info fw-bold text-uppercase">
                Power your performance
            </p>

            <h1 class="display-3 fw-bold mb-4">
                Potencia <span class="text-primary">sin límites.</span>
            </h1>

            <p class="lead text-white-50 mb-4">
                Descubre los componentes informáticos y periféricos
                que llevarán tu equipo al siguiente nivel.
            </p>


            <a href="{{ route('tienda') }}" class="btn btn-primary btn-lg">
                Explorar catálogo
            </a>


            <a href="{{ route('nosotros') }}"
                class="btn btn-outline-light btn-lg mb-2">
                Conócenos
            </a>

        </div>

        <div class="col-lg-5 text-center py-4">

            <h2 class="display-4 fw-bold">
                CORE<span class="text-primary">TECH</span>
            </h2>

            <p class="text-white-50">
                Hardware · Gaming · Tecnología
            </p>

        </div>

    </div>

</section>

<!-- Categorías -->
<section class="mb-5">

    <div class="text-center mb-4">

        <h2 class="fw-bold">
            Explora nuestras categorías
        </h2>

        <p class="text-white-50">
            Todo lo que necesitas para construir y mejorar tu equipo.
        </p>

    </div>

    <div class="row g-4 justify-content-center">

        @foreach ($categorias as $categoria)

        <div class="col-12 col-sm-6 col-lg-4">

            <div class="card bg-black text-light border-secondary h-100 rounded-3">

                <div class="card-body text-center p-4">

                    <h4 class="text-info fw-bold mb-3">
                        {{ $categoria->nombre }}
                    </h4>

                    <p class="text-white-50 mb-0">
                        {{ $categoria->descripcion }}
                    </p>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>

<!-- Características de CoreTech -->
<section class="border-top border-secondary pt-5">

    <div class="text-center mb-4">

        <h2 class="fw-bold">
            ¿Por qué CoreTech?
        </h2>

    </div>

    <div class="row g-4 text-center">

        <div class="col-md-4">

            <h4 class="text-info">
                Control de stock
            </h4>

            <p class="text-white-50">
                Consulta productos con existencias disponibles.
            </p>

        </div>

        <div class="col-md-4">

            <h4 class="text-info">
                Acceso seguro
            </h4>

            <p class="text-white-50">
                Gestiona tus compras desde tu cuenta personal.
            </p>

        </div>

        <div class="col-md-4">

            <h4 class="text-info">
                Atención al cliente
            </h4>

            <p class="text-white-50">
                Estamos aquí para resolver tus dudas.
            </p>

        </div>

    </div>

</section>

@endsection
