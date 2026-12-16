<x-layouts.app title="Crear cuenta">

    <section class="py-5" aria-labelledby="register-title">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-5">
                <h1 id="register-title" class="mb-4">Crear cuenta</h1>

                <form action="{{ route('register.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name"
                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                            autocomplete="name" required @error('name') aria-invalid="true"
                            aria-describedby="name-error" @enderror>
                        @error('name')
                            <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            autocomplete="email" required @error('email') aria-invalid="true"
                            aria-describedby="email-error" @enderror>
                        @error('email')
                            <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                            required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        @error('password')
                            <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Confirmar contraseña
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Crear cuenta
                    </button>
                </form>

                <p class="mt-3 mb-0">
                    ¿Ya tenés una cuenta?
                    <a href="{{ route('login') }}">Iniciá sesión</a>
                </p>
            </div>
        </div>
    </section>

</x-layouts.app>