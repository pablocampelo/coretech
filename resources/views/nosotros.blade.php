@extends('layouts.coretech')

@section('title', 'Nosotros')

@section('content')

<!-- Presentación -->
<section class="text-center mb-5">

    <p class="text-info fw-bold text-uppercase">
        Conoce CoreTech
    </p>

    <h1 class="display-4 fw-bold mb-3">
        Tecnología. Pasión.
        <span class="text-primary">Rendimiento.</span>
    </h1>

    <p class="lead text-white-50">
        Compartimos tu pasión por la informática.
    </p>

</section>

<!-- Quiénes somos -->
<section class="bg-black border border-secondary rounded-4 p-4 p-md-5 mb-5">

    <div class="row align-items-center">

        <div class="col-lg-7">

            <h2 class="fw-bold mb-4">
                Quiénes somos
            </h2>

            <p class="text-white-50">
                CoreTech es una empresa especializada en la
                comercialización de componentes informáticos
                y periféricos.
            </p>

            <p class="text-white-50">
                Nuestro objetivo es ofrecer soluciones tecnológicas
                adaptadas a las necesidades de gamers, profesionales
                y entusiastas de la informática.
            </p>

            <p class="text-white-50 mb-0">
                Queremos facilitar la elección de los componentes
                necesarios para construir, actualizar y mejorar
                cualquier equipo informático.
            </p>

        </div>

        <div class="col-lg-5 text-center py-4">

            <h2 class="display-4 fw-bold">
                CORE<span class="text-primary">TECH</span>
            </h2>

            <p class="text-white-50">
                Power your performance.
            </p>

        </div>

    </div>

</section>

<!-- Valores de la empresa -->
<section class="mb-5">

    <h2 class="text-center fw-bold mb-4">
        Nuestros valores
    </h2>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card bg-black text-light border-secondary h-100 rounded-3">

                <div class="card-body text-center p-4">

                    <h3 class="h4 text-info fw-bold">
                        Calidad
                    </h3>

                    <p class="text-white-50 mb-0">
                        Seleccionamos componentes de fabricantes
                        reconocidos en el sector tecnológico.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-black text-light border-secondary h-100 rounded-3">

                <div class="card-body text-center p-4">

                    <h3 class="h4 text-info fw-bold">
                        Rendimiento
                    </h3>

                    <p class="text-white-50 mb-0">
                        Apostamos por productos que permitan
                        aprovechar al máximo cada equipo.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-black text-light border-secondary h-100 rounded-3">

                <div class="card-body text-center p-4">

                    <h3 class="h4 text-info fw-bold">
                        Confianza
                    </h3>

                    <p class="text-white-50 mb-0">
                        Buscamos ofrecer una experiencia de compra
                        sencilla, transparente y segura.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Llamada a la acción -->
<section class="bg-black border border-secondary rounded-4 text-center p-5">

    <h2 class="fw-bold mb-3">
        ¿Hablamos de tecnología?
    </h2>

    <p class="text-white-50 mb-4">
        Estamos aquí para ayudarte.
    </p>

    <a href="{{ route('contacto') }}"
        class="btn btn-primary btn-lg">
        Contacta con nosotros
    </a>

</section>

@endsection
