<x-layouts.app title="Contrataciones">

    <section class="py-5" aria-labelledby="requests-title">

        <h1 id="requests-title">Contrataciones</h1>

        <p class="text-muted mb-4">
            Consultá los servicios solicitados y el estado de sus pagos.
        </p>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Servicio</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Importe</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Pago</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($serviceRequests as $serviceRequest)
                        <tr>
                            <td>{{ $serviceRequest->id }}</td>

                            <td>
                                {{ $serviceRequest->nombre }}
                                <br>
                                <small class="text-muted">
                                    {{ $serviceRequest->email }}
                                </small>
                            </td>

                            <td>
                                {{ $serviceRequest->service?->nombre ?? 'Servicio eliminado' }}
                            </td>

                            <td>
                                {{ $serviceRequest->created_at->format('d/m/Y H:i') }}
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
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Todavía no hay contrataciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $serviceRequests->links() }}

        <a href="{{ route('admin.dashboard') }}"
            class="btn btn-outline-secondary mt-3">
            Volver al panel
        </a>

    </section>

</x-layouts.app>