<x-layouts.app title="{{ $post->titulo }}">

    <article class="py-5" aria-labelledby="post-title">
        <header class="mb-4">
            <a href="{{ route('blog.index') }}">
                &larr; Volver al blog
            </a>

            <h1 id="post-title" class="mt-3">
                {{ $post->titulo }}
            </h1>

            @if ($post->fecha_publicacion)
                <p class="text-muted">
                    <time datetime="{{ $post->fecha_publicacion->toDateString() }}">
                        {{ $post->fecha_publicacion->format('d/m/Y') }}
                    </time>
                </p>
            @endif

            <p class="lead">
                {{ $post->extracto }}
            </p>

            @if ($post->categories->isNotEmpty())
                <ul class="list-inline" aria-label="Categorías">
                    @foreach ($post->categories as $category)
                        <li class="list-inline-item">
                            <span class="badge bg-secondary">
                                {{ $category->nombre }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </header>

        @if ($post->imagen)
            <img
                src="{{ asset('storage/' . $post->imagen) }}"
                alt="Imagen relacionada con {{ $post->titulo }}"
                class="img-fluid rounded mb-4"
            >
        @endif

        <div class="post-content">
            {{ $post->contenido }}
        </div>
    </article>

</x-layouts.app>