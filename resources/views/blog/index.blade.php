<x-layouts.app title="Blog y novedades">

    <section class="py-5" aria-labelledby="blog-title">
        <header class="mb-4">
            <h1 id="blog-title">Blog y novedades</h1>

            <p>
                Consejos, novedades y recomendaciones sobre servicio técnico informático.
            </p>
        </header>

        @forelse ($posts as $post)
            <article class="blog-post-item mb-4">
                <h2 class="h4">
                    <a href="{{ route('blog.show', $post) }}">
                        {{ $post->titulo }}
                    </a>
                </h2>

                @if ($post->fecha_publicacion)
                    <p class="text-muted">
                        <time datetime="{{ $post->fecha_publicacion->toDateString() }}">
                            {{ $post->fecha_publicacion->format('d/m/Y') }}
                        </time>
                    </p>
                @endif

                <p>
                    {{ $post->extracto }}
                </p>

                @if ($post->categories->isNotEmpty())
                    <p class="mb-2">
                        <span class="visually-hidden">Categorías: </span>

                        @foreach ($post->categories as $category)
                            <span class="badge bg-secondary">
                                {{ $category->nombre }}
                            </span>
                        @endforeach
                    </p>
                @endif

                <a href="{{ route('blog.show', $post) }}">
                    Leer artículo
                </a>
            </article>
        @empty
            <p>
                Todavía no hay publicaciones disponibles.
            </p>
        @endforelse

        {{ $posts->links() }}
    </section>

</x-layouts.app>