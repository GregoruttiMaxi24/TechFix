<x-layouts.app title="Iniciar sesión">

    <section class="py-5" aria-labelledby="login-title">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-5">

                <h1 id="login-title" class="mb-4">
                    Iniciar sesión
                </h1>

                <form action="{{ route('login.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Correo electrónico
                        </label>

                        <input type="email" id="email" name="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            autocomplete="username" @error('email') aria-invalid="true" aria-describedby="email-error"
                            @enderror>

                        @error('email')
                            <div id="email-error" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            Contraseña
                        </label>

                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" autocomplete="current-password"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>

                        @error('password')
                            <div id="password-error" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Iniciar sesión
                    </button>
                </form>

                <p class="mt-3 mb-0">
                    ¿Todavía no tenés cuenta?
                    <a href="{{ route('register.create') }}">
                        Registrate
                    </a>
                </p>

            </div>
        </div>
    </section>

</x-layouts.app>