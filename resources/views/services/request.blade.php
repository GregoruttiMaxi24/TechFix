<x-layouts.app title="Solicitar servicio">

    <section class="py-5" aria-labelledby="request-title">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-7">

                <header class="mb-4">
                    <a href="{{ route('home') }}">
                        Volver a los servicios
                    </a>

                    <h1 id="request-title" class="mt-3">
                        Solicitar servicio
                    </h1>

                    <h2 class="h4">
                        {{ $service->nombre }}
                    </h2>

                    <p class="text-muted">
                        {{ $service->descripcion }}
                    </p>

                    <p>
                        Precio: ${{ number_format($service->precio, 0, ',', '.') }}
                    </p>
                </header>

                <form
                    action="{{ route('services.request.store', $service->slug) }}"
                    method="POST"
                    novalidate
                >
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            class="form-control @error('nombre') is-invalid @enderror"
                            value="{{ old('nombre', auth()->check() ? auth()->user()->name : '') }}"
                            @error('nombre')
                                aria-invalid="true"
                                aria-describedby="nombre-error"
                            @enderror
                        >

                        @error('nombre')
                            <div id="nombre-error" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}"
                            @error('email')
                                aria-invalid="true"
                                aria-describedby="email-error"
                            @enderror
                        >

                        @error('email')
                            <div id="email-error" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label">
                            Teléfono (opcional)
                        </label>

                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            class="form-control @error('telefono') is-invalid @enderror"
                            value="{{ old('telefono') }}"
                            @error('telefono')
                                aria-invalid="true"
                                aria-describedby="telefono-error"
                            @enderror
                        >

                        @error('telefono')
                            <div id="telefono-error" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="mensaje" class="form-label">
                            Mensaje
                        </label>

                        <textarea
                            id="mensaje"
                            name="mensaje"
                            rows="5"
                            class="form-control @error('mensaje') is-invalid @enderror"
                            @error('mensaje')
                                aria-invalid="true"
                                aria-describedby="mensaje-error"
                            @enderror
                        >{{ old('mensaje') }}</textarea>

                        @error('mensaje')
                            <div id="mensaje-error" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Enviar solicitud
                    </button>
                </form>

            </div>
        </div>
    </section>

</x-layouts.app>