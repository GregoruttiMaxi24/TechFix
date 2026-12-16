@props(['title' => 'Inicio'])

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#252936">

    <title>{{ $title }} | TechFix</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body>

    <header class="site-header">
        <nav class="navbar navbar-dark navbar-expand-lg tech-navbar" aria-label="Navegación principal">
            <div class="container">
                <a class="navbar-brand tech-brand" href="{{ route('home') }}">
                    <span class="brand-icon" aria-hidden="true">T</span>
                    TechFix<span class="brand-dot">.</span>
                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#main-navigation"
                    aria-controls="main-navigation"
                    aria-expanded="false"
                    aria-label="Mostrar u ocultar navegación"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="main-navigation">
                    <ul class="navbar-nav ms-auto gap-2">
                        <li class="nav-item">
                            <a
                                class="nav-link tech-nav-link"
                                href="{{ route('home') }}"
                                @if (request()->routeIs('home')) aria-current="page" @endif
                            >
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link tech-nav-link"
                                href="{{ route('home') }}#servicios"
                            >
                                Servicios
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link tech-nav-link"
                                href="{{ route('blog.index') }}"
                                @if (request()->routeIs('blog.*')) aria-current="page" @endif
                            >
                                Blog
                            </a>
                        </li>

                        @guest
                            <li class="nav-item">
                                <a class="nav-link tech-nav-link" href="{{ route('login') }}">
                                    Iniciar sesión
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link tech-nav-link" href="{{ route('register.create') }}">
                                    Crear cuenta
                                </a>
                            </li>
                        @else
                            @if (auth()->user()->is_admin)
                                <li class="nav-item">
                                    <a
                                        class="nav-link tech-nav-link"
                                        href="{{ route('admin.dashboard') }}"
                                        @if (request()->routeIs('admin.*')) aria-current="page" @endif
                                    >
                                        Administración
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a
                                        class="nav-link tech-nav-link"
                                        href="{{ route('profile.edit') }}"
                                        @if (request()->routeIs('profile.*')) aria-current="page" @endif
                                    >
                                        Mi perfil
                                    </a>
                                </li>
                                
                                <li class="nav-item">
                                    <form action="{{ route('admin.logout') }}" method="POST">
                                        @csrf

                                        <button type="submit" class="nav-link tech-nav-link border-0 bg-transparent">
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </li>

                            @else
                                <li class="nav-item">
                                    <a
                                        class="nav-link tech-nav-link"
                                        href="{{ route('profile.edit') }}"
                                        @if (request()->routeIs('profile.*')) aria-current="page" @endif
                                    >
                                        Mi perfil
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link tech-nav-link {{ request()->routeIs('services.requests.*') ? 'active' : '' }}"
                                    href="{{ route('services.requests.index') }}">
                                    Mis contrataciones
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <span class="nav-link tech-nav-link">
                                        {{ auth()->user()->name }}
                                    </span>
                                </li>

                                <li class="nav-item">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button type="submit" class="nav-link tech-nav-link border-0 bg-transparent">
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            @endif
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="contenido-principal" class="container site-main py-4 py-md-5">

        @if (session('status') || session('success'))
            <div class="alert alert-success tech-alert" role="status">
                {{ session('status') ?? session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger tech-alert" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}

    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <a href="{{ route('home') }}" class="footer-brand">
                TechFix<span class="brand-dot">.</span>
            </a>

            <p class="footer-copy mb-0">
                © {{ date('Y') }} TechFix. Todos los derechos reservados.
            </p>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[data-bs-toggle="collapse"]').forEach((toggle) => {
            const target = document.querySelector(toggle.getAttribute('data-bs-target'));

            if (!target) {
                return;
            }

            toggle.addEventListener('click', () => {
                const expanded = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!expanded));
                target.classList.toggle('show', !expanded);
            });
        });
    </script>
</body>

</html>
