@extends('layouts.coretech')

@section('title', 'Iniciar sesión')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-5">

        <div class="card bg-black text-light border-secondary rounded-4">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <h1 class="h2 fw-bold">
                        Iniciar sesión
                    </h1>

                    <p class="text-white-50">
                        Accede a tu cuenta de CoreTech.
                    </p>

                </div>

                <form method="POST" action="{{ route('login') }}">

                    @csrf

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
                            autocomplete="email"
                            autofocus>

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
                            autocomplete="current-password">

                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            {{ $message }}
                        </span>
                        @enderror

                    </div>

                    <!-- Recordar sesión -->
                    <div class="form-check mb-4">

                        <input class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}>

                        <label class="form-check-label" for="remember">
                            Recordarme
                        </label>

                    </div>

                    <!-- Botón de acceso -->
                    <button type="submit"
                        class="btn btn-primary w-100 py-2">

                        Iniciar sesión

                    </button>

                    <!-- Recuperar contraseña -->
                    @if (Route::has('password.request'))

                    <div class="text-center mt-3">

                        <a href="{{ route('password.request') }}"
                            class="text-info text-decoration-none">

                            ¿Has olvidado tu contraseña?

                        </a>

                    </div>

                    @endif

                </form>

                <hr class="border-secondary my-4">

                <div class="text-center">

                    <p class="text-white-50">
                        ¿Todavía no tienes cuenta?
                    </p>

                    <a href="{{ route('register') }}"
                        class="btn btn-outline-light w-100">

                        Crear una cuenta

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
