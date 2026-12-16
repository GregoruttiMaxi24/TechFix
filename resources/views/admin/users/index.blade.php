<x-layouts.app title="Administrar usuarios">

    <section class="py-5" aria-labelledby="users-title">
        <header class="mb-4">
            <h1 id="users-title">Usuarios</h1>
            <p class="text-muted">
                Consultá los usuarios registrados y sus datos.
            </p>
        </header>

        @if ($users->isEmpty())
            <div class="alert alert-info" role="status">
                Todavía no hay usuarios registrados.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <caption class="visually-hidden">Usuarios registrados.</caption>
                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Correo electrónico</th>
                            <th scope="col">Rol</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->is_admin ? 'Administrador' : 'Usuario' }}</td>
                                <td>
                                    <a
                                        href="{{ route('admin.users.show', $user) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Ver detalle
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mt-3">
            Volver al panel
        </a>
    </section>

</x-layouts.app>
