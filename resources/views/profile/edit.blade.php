<x-layouts.app title="Mi perfil">

    <section class="py-5" aria-labelledby="profile-title">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-7">

                <header class="mb-4">
                    <a href="{{ route('home') }}">Volver al inicio</a>
                    <h1 id="profile-title" class="mt-3">Mi perfil</h1>
                    <p class="text-muted">Desde acá podés consultar y actualizar tus datos personales.</p>
                </header>

                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}" required @error('name') aria-invalid="true"
                            aria-describedby="name-error" @enderror>
                        @error('name')
                            <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}" required @error('email') aria-invalid="true"
                            aria-describedby="email-error" @enderror>
                        @error('email')
                            <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>
                </form>

            </div>
        </div>
    </section>

</x-layouts.app>