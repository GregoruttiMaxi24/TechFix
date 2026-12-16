<x-layouts.app title="Administrar publicaciones">

    <section class="py-5" aria-labelledby="posts-title">

        <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h1 id="posts-title">Publicaciones del blog</h1>
                <p class="text-muted mb-0">
                    Administrá los artículos publicados y los borradores.
                </p>
            </div>

            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                Nueva publicación
            </a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($posts->isEmpty())
            <div class="alert alert-info" role="status">
                Todavía no hay publicaciones para administrar.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <caption class="visually-hidden">
                        Listado de publicaciones del blog.
                    </caption>

                    <thead>
                        <tr>
                            <th scope="col">Título</th>
                            <th scope="col">Categorías</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td>{{ $post->titulo }}</td>
                                <td>
                                    @forelse ($post->categories as $category)
                                        <span class="badge bg-secondary">{{ $category->nombre }}</span>
                                    @empty
                                        Sin categorías
                                    @endforelse
                                </td>

                                <td>
                                    @if (!$post->publicado)
                                        <span class="badge bg-secondary">Borrador</span>
                                    @elseif ($post->fecha_publicacion && $post->fecha_publicacion->isFuture())
                                        <span class="badge bg-warning text-dark">Programado</span>
                                    @else
                                        <span class="badge bg-success">Publicado</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($post->fecha_publicacion)
                                        {{ $post->fecha_publicacion->format('d/m/Y') }}
                                    @else
                                        Sin fecha
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a
                                            href="{{ route('admin.posts.edit', $post) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('admin.posts.destroy', $post) }}"
                                            method="POST"
                                            onsubmit="return confirm(@js('¿Seguro que querés eliminar la publicación «' . $post->titulo . '»?'));"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                            >
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mt-3">
            Volver al panel
        </a>

    </section>

</x-layouts.app>