<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CoreTech | @yield('title')</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/coretech.css') }}">

</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100">

    <!-- Menú de navegación -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary">

        <div class="container">

            <a class="navbar-brand fw-bold fs-3" href="{{ route('inicio') }}">

                CORE<span class="text-primary">TECH</span>

            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCoreTech"
                aria-controls="navbarCoreTech"
                aria-expanded="false"
                aria-label="Abrir menú">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarCoreTech">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- Inicio -->

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}"
                            href="{{ route('inicio') }}">

                            Inicio

                        </a>

                    </li>

                    <!-- Tienda -->

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tienda') ? 'active' : '' }}"
                            href="{{ route('tienda') }}">
                            Tienda
                        </a>
                    </li>

                    @auth

                    <li class="nav-item">

                        <a href="{{ route('carrito.index') }}"
                            class="nav-link {{ request()->routeIs('carrito.*') ? 'active' : '' }}">

                            Carrito
                            <span class="badge bg-primary">
                                {{ array_sum(session('carrito', [])) }}
                            </span>

                        </a>

                    </li>

                    @endauth

                    <!-- Nosotros -->

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}"
                            href="{{ route('nosotros') }}">

                            Nosotros

                        </a>

                    </li>

                    <!-- Contacto -->

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}"
                            href="{{ route('contacto') }}">

                            Contacto

                        </a>

                    </li>

                    <!-- Usuarios no autenticados -->

                    @guest

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                            href="{{ route('login') }}">

                            Iniciar sesión

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="btn btn-primary ms-lg-2"
                            href="{{ route('register') }}">

                            Registrarse

                        </a>

                    </li>

                    @endguest

                    <!-- Usuarios autenticados -->

                    @auth

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            {{ Auth::user()->name }}

                        </a>

                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">

                            <!-- Acceso exclusivo del administrador -->

                            @if (Auth::user()->rol === 'admin')

                            <li>

                                <a class="dropdown-item text-info"
                                    href="{{ route('admin.index') }}">

                                    Panel de administración

                                </a>

                            </li>

                            <li>

                                <hr class="dropdown-divider">

                            </li>

                            @endif

                            <li>
                                <a class="dropdown-item" href="{{ route('pedidos.index') }}">
                                    Mis pedidos
                                </a>
                            </li>

                            <!-- Cerrar sesión -->

                            <li>

                                <form method="POST" action="{{ route('logout') }}">

                                    @csrf

                                    <button type="submit" class="dropdown-item">

                                        Cerrar sesión

                                    </button>

                                </form>

                            </li>

                        </ul>

                    </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>

    <!-- Contenido principal -->

    <main class="container py-5 flex-grow-1">

        @yield('content')

    </main>

    <!-- Pie de página -->

    <footer class="bg-black border-top border-secondary py-4 mt-auto">

        <div class="container text-center">

            <h5 class="fw-bold">

                CORE<span class="text-primary">TECH</span>

            </h5>

            <p class="text-white-50 mb-2">

                Power your performance.

            </p>

            <p class="small text-white-50 mb-0">

                &copy; {{ date('Y') }} CoreTech. Todos los derechos reservados.

            </p>

        </div>

    </footer>

</body>

</html>
