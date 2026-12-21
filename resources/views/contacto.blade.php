@extends('layouts.coretech')

@section('title', 'Contacto')

@section('content')

<!-- Presentación -->
<section class="text-center mb-5">

    <p class="text-info fw-bold text-uppercase">
        Estamos para ayudarte
    </p>

    <h1 class="display-4 fw-bold mb-3">
        Contacta con <span class="text-primary">nosotros.</span>
    </h1>

    <p class="lead text-white-50">
        Resolvemos tus dudas sobre productos,
        componentes y compras.
    </p>

</section>

<!-- Información de contacto -->
<section class="mb-5">

    <div class="row g-4">

        <div class="col-md-6">

            <div class="card bg-black text-light border-secondary rounded-3 h-100">

                <div class="card-body text-center p-4">

                    <h2 class="h4 text-info fw-bold mb-3">
                        Correo electrónico
                    </h2>

                    <p class="text-white-50 mb-0">
                        contacto@coretech.test
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card bg-black text-light border-secondary rounded-3 h-100">

                <div class="card-body text-center p-4">

                    <h2 class="h4 text-info fw-bold mb-3">
                        Horario de atención
                    </h2>

                    <p class="text-white-50 mb-0">
                        Lunes a viernes de 9:00 a 18:00.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card bg-black text-light border-secondary rounded-3 h-100">

                <div class="card-body text-center p-4">

                    <h2 class="h4 text-info fw-bold mb-3">
                        Soporte técnico
                    </h2>

                    <p class="text-white-50 mb-0">
                        Asesoramiento sobre componentes
                        informáticos y periféricos.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card bg-black text-light border-secondary rounded-3 h-100">

                <div class="card-body text-center p-4">

                    <h2 class="h4 text-info fw-bold mb-3">
                        Atención comercial
                    </h2>

                    <p class="text-white-50 mb-0">
                        Consultas sobre productos,
                        disponibilidad y compras.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Preguntas frecuentes -->
<section class="bg-black border border-secondary rounded-4 p-4 p-md-5">

    <h2 class="fw-bold mb-4">
        Preguntas frecuentes
    </h2>

    <div class="accordion" id="preguntasFrecuentes"
        data-bs-theme="dark">

        <!-- Pregunta 1 -->
        <div class="accordion-item">

            <h3 class="accordion-header">

                <button class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#pregunta1"
                    aria-expanded="false"
                    aria-controls="pregunta1">

                    ¿Necesito registrarme para comprar?

                </button>

            </h3>

            <div id="pregunta1"
                class="accordion-collapse collapse"
                data-bs-parent="#preguntasFrecuentes">

                <div class="accordion-body">

                    Sí. Para acceder al catálogo y realizar
                    compras necesitas disponer de una cuenta
                    de usuario.

                </div>

            </div>

        </div>

        <!-- Pregunta 2 -->
        <div class="accordion-item">

            <h3 class="accordion-header">

                <button class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#pregunta2"
                    aria-expanded="false"
                    aria-controls="pregunta2">

                    ¿Cómo puedo consultar las existencias?

                </button>

            </h3>

            <div id="pregunta2"
                class="accordion-collapse collapse"
                data-bs-parent="#preguntasFrecuentes">

                <div class="accordion-body">

                    El catálogo muestra únicamente los
                    productos que tienen unidades disponibles.

                </div>

            </div>

        </div>

        <!-- Pregunta 3 -->
        <div class="accordion-item">

            <h3 class="accordion-header">

                <button class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#pregunta3"
                    aria-expanded="false"
                    aria-controls="pregunta3">

                    ¿Cómo funciona el carrito?

                </button>

            </h3>

            <div id="pregunta3"
                class="accordion-collapse collapse"
                data-bs-parent="#preguntasFrecuentes">

                <div class="accordion-body">

                    Puedes añadir productos, modificar sus
                    cantidades o eliminarlos antes de
                    finalizar la compra.

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
