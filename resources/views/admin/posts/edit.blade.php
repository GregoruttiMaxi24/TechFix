<x-layouts.app title="Editar publicación">

    <section class="py-5" aria-labelledby="edit-title">

        <header class="mb-4">
            <h1 id="edit-title">Editar publicación</h1>
            <p class="text-muted">
                Modificá los datos del artículo seleccionado.
            </p>
        </header>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                Revisá los campos marcados antes de continuar.
            </div>
        @endif

        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" id="titulo" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                    value="{{ old('titulo', $post->titulo) }}">
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="slug" class="form-label">Slug (opcional)</label>
                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                    value="{{ old('slug', $post->slug) }}" aria-describedby="slug-help">
                <div id="slug-help" class="form-text">
                    Identificador de la URL. Si lo dejás vacío, se generará
                    automáticamente a partir del título.
                </div>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="extracto" class="form-label">Extracto *</label>
                <textarea id="extracto" name="extracto" class="form-control @error('extracto') is-invalid @enderror"
                    rows="3">{{ old('extracto', $post->extracto) }}</textarea>
                @error('extracto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="contenido" class="form-label">Contenido *</label>
                <textarea id="contenido" name="contenido" class="form-control @error('contenido') is-invalid @enderror"
                    rows="10">{{ old('contenido', $post->contenido) }}</textarea>
                @error('contenido')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <fieldset class="mb-3">
                <legend class="form-label">Categorías</legend>
                @foreach ($categories as $category)
                    <div class="form-check">
                        <input
                            type="checkbox"
                            id="category-{{ $category->id }}"
                            name="categories[]"
                            value="{{ $category->id }}"
                            class="form-check-input"
                            @checked(in_array($category->id, old('categories', $post->categories->modelKeys())))
                        >
                        <label for="category-{{ $category->id }}" class="form-check-label">
                            {{ $category->nombre }}
                        </label>
                    </div>
                @endforeach
                @error('categories')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('categories.*')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </fieldset>

            <div class="mb-3">
                <label for="imagen" class="form-label">Cambiar imagen</label>
                <input type="file" id="imagen" name="imagen" class="form-control @error('imagen') is-invalid @enderror"
                    accept="image/*">
                <div class="form-text">
                    Si no seleccionás una imagen nueva, se conserva la actual.
                    Tamaño máximo: 2 MB.
                </div>
                @error('imagen')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($post->imagen)
                    <div class="mt-3">
                        <p>Imagen actual:</p>
                        <img src="{{ asset('storage/' . $post->imagen) }}" alt="Imagen actual de {{ $post->titulo }}"
                            class="img-fluid rounded" style="max-width: 300px;">
                    </div>
                @endif
            </div>


            <div class="mb-3">
                <label for="fecha_publicacion" class="form-label">
                    Fecha de publicación
                </label>

                <input type="date" id="fecha_publicacion" name="fecha_publicacion"
                    class="form-control @error('fecha_publicacion') is-invalid @enderror"
                    value="{{ old(
                        'fecha_publicacion',
                        $post->fecha_publicacion?->format('Y-m-d')
                    ) }}">

                @error('fecha_publicacion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-check mb-4">
                <input type="checkbox" id="publicado" name="publicado" value="1" class="form-check-input"
                    @if(old('publicado', $post->publicado)) checked @endif>
                <label for="publicado" class="form-check-label">
                    Publicar artículo
                </label>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                    Guardar cambios
                </button>

                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </section>

</x-layouts.app>