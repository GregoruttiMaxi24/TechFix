
<x-layouts.app title="Mis contrataciones">

    <section class="py-5" aria-labelledby="requests-title">
        <div class="container">

            <header class="mb-4">
                <h1 id="requests-title">Mis contrataciones</h1>
                <p class="text-secondary">
                    Consultá los servicios que solicitaste y el estado de cada contratación.
                </p>
            </header>

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($serviceRequests->isEmpty())
                <div class="card p-4">
                    <h2 class="h5">Todavía no tenés contrataciones</h2>
                    <p class="mb-3">
                        Cuando solicites un servicio, vas a poder consultar su información desde acá.
                    </p>
                    <div>
                        <a href="{{ route('home') }}#servicios" class="btn btn-primary">
                            Ver servicios
                        </a>
                    </div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-hover align-middle">
                        <caption class="visually-hidden">
                            Historial de servicios contratados.
                        </caption>
                        <thead>
                            <tr>
                                <th scope="col">Servicio</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Importe</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Pago</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($serviceRequests as $serviceRequest)
                                <tr>
                                    <td>
                                        {{ $serviceRequest->service?->nombre ?? 'Servicio no disponible' }}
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
                                        {{ ucfirst($serviceRequest->estado_pago) }}
                                    </td>
                                    <td>
                                        @if (
                                            $serviceRequest->estado === 'pendiente' &&
                                            $serviceRequest->estado_pago !== 'aprobado'
                                        )
                                            <form
                                                action="{{ route('services.requests.cancel', $serviceRequest) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Estás seguro de que querés cancelar esta contratación?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    Cancelar
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-secondary">Sin acciones</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $serviceRequests->links() }}
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>
