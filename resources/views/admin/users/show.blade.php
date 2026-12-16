<x-layouts.app title="Detalle del usuario">

    <section class="py-5" aria-labelledby="user-title">
        <header class="mb-4">
            <a href="{{ route('admin.users.index') }}">Volver al listado</a>
            <h1 id="user-title" class="mt-3">{{ $user->name }}</h1>
        </header>

        <dl class="row mb-5">
            <dt class="col-sm-3">Correo electrónico</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>

            <dt class="col-sm-3">Rol</dt>
            <dd class="col-sm-9">{{ $user->is_admin ? 'Administrador' : 'Usuario' }}</dd>
        </dl>


        <h2 class="h3 mb-3">Servicios y solicitudes</h2>

        @if ($user->serviceRequests->isEmpty())
            <p class="text-muted">
                Este usuario todavía no tiene servicios solicitados.
            </p>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <caption class="visually-hidden">
                        Servicios asociados a {{ $user->name }}.
                    </caption>

                    <thead>
                        <tr>
                            <th scope="col">Servicio</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Importe</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Pago</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($user->serviceRequests as $serviceRequest)
                            <tr>
                                <td>
                                    {{ $serviceRequest->service?->nombre ?? 'Servicio eliminado' }}
                                </td>

                                <td>
                                    {{ $serviceRequest->created_at->format('d/m/Y') }}
                                </td>

                                <td>
                                    ${{ number_format($serviceRequest->precio, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ ucfirst($serviceRequest->estado) }}
                                </td>

                                <td>
                                    @if ($serviceRequest->estado_pago === 'aprobado')
                                        <span class="badge bg-success">Aprobado</span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            {{ ucfirst($serviceRequest->estado_pago) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif


        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary mt-3">
            Volver al listado
        </a>
    </section>

</x-layouts.app>