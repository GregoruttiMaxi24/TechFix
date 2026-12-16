<x-layouts.app title="Panel de administración">

    <section class="py-5" aria-labelledby="dashboard-title">

        <h1 id="dashboard-title">Panel de administración</h1>

        <p class="text-muted mb-4">
            Bienvenido, {{ auth()->user()->name }}.
        </p>

        <h2 class="h4 mb-3">Resumen del sitio</h2>

        <div class="row g-3 mb-5">

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <p class="mb-2" style="color: #aab4c8;">Usuarios</p>
                        <p class="fs-2 fw-bold mb-0" style="color: #38bdf8;">
                            {{ $totalUsuarios }}
                        </p>
                        <small style="color: #aab4c8;">Registrados en el sitio</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <p class="mb-2" style="color: #aab4c8;">Publicaciones</p>
                        <p class="fs-2 fw-bold mb-0" style="color: #a78bfa;">
                            {{ $totalPublicaciones }}
                        </p>
                        <small style="color: #aab4c8;">Entradas del blog</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <p class="mb-2" style="color: #aab4c8;">Contrataciones</p>
                        <p class="fs-2 fw-bold mb-0" style="color: #fbbf24;">
                            {{ $totalContrataciones }}
                        </p>
                        <small style="color: #aab4c8;">Solicitudes recibidas</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <p class="mb-2" style="color: #aab4c8;">Pagos aprobados</p>
                        <p class="fs-2 fw-bold mb-0" style="color: #34d399;">
                            {{ $pagosAprobados }}
                        </p>
                        <small style="color: #aab4c8;">Pagos acreditados</small>
                    </div>
                </div>
            </div>

        </div>

        <h2 class="h4 mb-3">Administración</h2>

        <div class="row g-3 mb-4">

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <h3 class="h5 mb-3" style="color: #f1f5f9;">
                            Publicaciones
                        </h3>
                        <p style="color: #aab4c8;">
                            Administrá las publicaciones del blog.
                        </p>
                        <a href="{{ route('admin.posts.index') }}"
                            class="btn btn-outline-primary">
                            Administrar publicaciones
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <h3 class="h5 mb-3" style="color: #f1f5f9;">
                            Usuarios
                        </h3>
                        <p style="color: #aab4c8;">
                            Consultá los usuarios y sus contrataciones.
                        </p>
                        <a href="{{ route('admin.users.index') }}"
                            class="btn btn-outline-primary">
                            Ver usuarios
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0"
                    style="background-color: #151f32; color: #f1f5f9;">
                    <div class="card-body p-4">
                        <h3 class="h5 mb-3" style="color: #f1f5f9;">
                            Contrataciones
                        </h3>
                        <p style="color: #aab4c8;">
                            Consultá los servicios solicitados.
                        </p>
                        <a href="{{ route('admin.service-requests.index') }}"
                            class="btn btn-outline-primary">
                            Ver contrataciones
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-outline-danger">
                Cerrar sesión
            </button>
        </form>

    </section>

</x-layouts.app>
