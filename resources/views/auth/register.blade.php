@extends('layouts.coretech')

@section('title', 'Registro')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-5">

        <div class="card bg-black text-light border-secondary rounded-4">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <h1 class="h2 fw-bold">
                        Crear una cuenta
                    </h1>

                    <p class="text-white-50">
                        Forma parte de CoreTech.
                    </p>

                </div>

                <form method="POST" action="{{ route('register') }}">

                    @csrf

                    <!-- Nombre -->
                    <div class="mb-3">

                        <label for="name" class="form-label">
                            Nombre completo
                        </label>

                        <input id="name"
                            type="text"
                            class="form-control bg-dark text-light border-secondary @error('name') is-invalid @enderror"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Introduce tu nombre"
                            required
                            autocomplete="name"
                            autofocus>

                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            {{ $message }}
                        </span>
                        @enderror

                    </div>

                    <!-- Correo electrónico -->
                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Correo electrónico
                        </label>

                        <input id="email"
                            type="email"
                            class="form-control bg-dark text-light border-secondary @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nombre@ejemplo.com"
                            required
                            autocomplete="email">

                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            {{ $message }}
                        </span>
                        @enderror

                    </div>

                    <!-- Contraseña -->
                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Contraseña
                        </label>

                        <input id="password"
                            type="password"
                            class="form-control bg-dark text-light border-secondary @error('password') is-invalid @enderror"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password">

                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            {{ $message }}
                        </span>
                        @enderror

                    </div>

                    <!-- Confirmación de contraseña -->
                    <div class="mb-3">

                        <label for="password-confirm" class="form-label">
                            Confirmar contraseña
                        </label>

                        <input id="password-confirm"
                            type="password"
                            class="form-control bg-dark text-light border-secondary"
                            name="password_confirmation"
                            required
                            autocomplete="new-password">

                    </div>

                    <p class="small text-white-50 mb-4">
                        La contraseña debe contener al menos 8 caracteres.
                    </p>

                    <!-- Botón de registro -->
                    <button type="submit"
                        class="btn btn-primary w-100 py-2">

                        Crear cuenta

                    </button>

                </form>

                <hr class="border-secondary my-4">

                <div class="text-center">

                    <p class="text-white-50">
                        ¿Ya tienes una cuenta?
                    </p>

                    <a href="{{ route('login') }}"
                        class="btn btn-outline-light w-100">

                        Iniciar sesión

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
