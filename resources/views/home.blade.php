<x-layouts.app title="Inicio">

    {{-- Portada principal --}}
    <section
        class="hero-section mb-5"
        aria-labelledby="titulo-bienvenida"
    >
        <div class="hero-glow hero-glow-one" aria-hidden="true"></div>
        <div class="hero-glow hero-glow-two" aria-hidden="true"></div>

        <div class="hero-content" data-reveal>
            <span class="hero-eyebrow">
                <span class="status-dot" aria-hidden="true"></span>
                TECNOLOGÍA · REPARACIÓN · MANTENIMIENTO
            </span>

            <h1 id="titulo-bienvenida" class="hero-title">
                La tecnología funciona mejor con
                <span class="text-gradient">el cuidado adecuado.</span>
            </h1>

            <p class="hero-description">
                En TechFix te ayudamos a mantener tus dispositivos en
                buen estado con servicios de reparación y mantenimiento.
            </p>

            <div class="hero-actions">
                <a href="#servicios" class="btn btn-neon">
                    Conocer los servicios
                    <span aria-hidden="true">↗</span>
                </a>

                <a href="{{ route('blog.index') }}" class="btn btn-glass">
                    Explorar novedades
                </a>
            </div>

            <div class="hero-caption">
                <span class="hero-caption-line" aria-hidden="true"></span>
                <span>Soluciones tecnológicas, con un enfoque práctico.</span>
            </div>
        </div>
    </section>

    {{-- Servicios --}}
    <section
        id="servicios"
        class="content-section mb-5"
        aria-labelledby="titulo-servicios"
    >
        <div class="section-heading" data-reveal>
            <div>
                <span class="section-kicker">QUÉ PODEMOS HACER</span>

                <h2 id="titulo-servicios" class="section-title">
                    Nuestros servicios<span class="title-accent">.</span>
                </h2>

                <p class="section-description">
                    Soluciones para cuidar y mejorar tus dispositivos.
                </p>
            </div>

            <span class="section-index" aria-hidden="true">
                01 / SERVICIOS
            </span>
        </div>

        <div class="row g-4">
            @forelse ($services as $service)
                <div class="col-12 col-md-6 col-lg-4" data-reveal>
                    <article class="card service-card h-100">
                        <div class="card-body">
                            <div class="service-card-top">
                                <span class="service-icon" aria-hidden="true">
                                    <span>✳</span>
                                </span>

                                <span class="service-index">
                                    TECH / {{ sprintf('%02d', $loop->iteration) }}
                                </span>
                            </div>

                            <h3 class="service-title">
                                {{ $service->nombre }}
                            </h3>

                            <p class="service-description">
                                {{ $service->descripcion }}
                            </p>

                            <div class="service-card-footer">
                                <div>
                                    <span class="price-label">Precio</span>

                                    <p class="service-price mb-0">
                                        ${{ number_format($service->precio, 0, ',', '.') }}
                                    </p>
                                </div>

                                <span class="service-arrow" aria-hidden="true">
                                    ↗
                                </span>
                            </div>

                            <a
                                href="{{ route('services.request.create', $service->slug) }}"
                                class="btn btn-outline-primary mt-3"
                            >
                                Solicitar servicio
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <span class="empty-state-icon" aria-hidden="true">
                            ✳
                        </span>

                        <h3>Estamos preparando nuestros servicios</h3>

                        <p class="mb-0">
                            Próximamente vas a encontrar más información aquí.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Novedades --}}
    <section
        id="novedades"
        class="content-section news-section mb-4"
        aria-labelledby="titulo-novedades"
    >
        <div class="section-heading" data-reveal>
            <div>
                <span class="section-kicker">IDEAS Y CONOCIMIENTO</span>

                <h2 id="titulo-novedades" class="section-title">
                    Últimas novedades<span class="title-accent">.</span>
                </h2>

                <p class="section-description">
                    Artículos, consejos y contenido sobre tecnología.
                </p>
            </div>

            <a href="{{ route('blog.index') }}" class="text-link">
                Ver todo el blog
                <span aria-hidden="true">↗</span>
            </a>
        </div>

        <div class="news-list">
            @forelse ($posts as $post)
                <article class="news-card" data-reveal>
                    <div class="news-card-marker" aria-hidden="true">
                        <span>↗</span>
                    </div>

                    <div class="news-card-content">
                        <span class="news-label">ARTÍCULO</span>

                        <h3 class="news-title">
                            <a href="{{ route('blog.show', $post) }}">
                                {{ $post->titulo }}
                            </a>
                        </h3>

                        <p class="news-excerpt">
                            {{ $post->extracto }}
                        </p>

                        <a
                            href="{{ route('blog.show', $post) }}"
                            class="news-read-link"
                        >
                            Leer artículo
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty-state" data-reveal>
                    <span class="empty-state-icon" aria-hidden="true">
                        ✳
                    </span>

                    <h3>Pronto habrá nuevas publicaciones</h3>

                    <p class="mb-0">
                        Estamos preparando contenido para compartir con vos.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

</x-layouts.app>