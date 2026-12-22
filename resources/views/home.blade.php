@extends('layouts.app')

@section('title', 'Compra, intercambio y subasta de hardware')

@section('content')
    @php
        $catalogUrl = Route::has('listings.index') ? route('listings.index') : '#publicaciones';
    @endphp

    <div class="tr-home-page">

        <section class="tr-home-hero">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <span class="tr-home-hero__eyebrow">EL PUNTO DE ENCUENTRO DEL HARDWARE</span>

                        <h1 class="tr-home-hero__title">
                            Tu hardware tiene
                            <span>un próximo destino.</span>
                        </h1>

                        <p class="tr-home-hero__text">
                            Comprá, vendé e intercambiá componentes de PC.
                            Encontrá lo que necesitás y conectá con otros
                            apasionados por el hardware.
                        </p>

                        <div class="tr-home-hero__actions">
                            <a href="{{ $catalogUrl }}" class="btn btn-primary tr-home-hero__button">
                                Explorar componentes <span aria-hidden="true">→</span>
                            </a>

                            <a href="#conocer" class="btn btn-outline-tr tr-home-hero__button-secondary">
                                Conocer más
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="tr-home-hero__visual" role="img"
                            aria-label="Imagen destacada de componentes de computadora">
                            <span class="tr-home-hero__visual-label">TRADERIG / HARDWARE</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="tr-home-section tr-home-about" id="conocer">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <div class="tr-home-about__visual" role="img"
                            aria-label="Imagen representativa de componentes de hardware">
                            <span>HARDWARE / COMMUNITY</span>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <span class="tr-home-about__eyebrow">MÁS QUE UNA PLATAFORMA</span>

                        <h2 class="tr-section__title">
                            ¿Por qué <span>Traderig?</span>
                        </h2>

                        <p class="tr-home-about__text">
                            Creemos que el hardware puede tener más de una vida.
                            Por eso creamos un espacio donde los componentes encuentran
                            nuevas oportunidades y las personas pueden conectarse a través
                            de su pasión por la tecnología.
                        </p>

                        <div class="tr-home-about__points">
                            <div>
                                <span class="tr-home-about__number">01</span>
                                <div>
                                    <h3>Reutilizá y aprovechá</h3>
                                    <p>Dale una nueva oportunidad a componentes que todavía tienen mucho para ofrecer.</p>
                                </div>
                            </div>

                            <div>
                                <span class="tr-home-about__number">02</span>
                                <div>
                                    <h3>Conectá con la comunidad</h3>
                                    <p>Encontrá personas que comparten tus intereses y necesidades.</p>
                                </div>
                            </div>

                            <div>
                                <span class="tr-home-about__number">03</span>
                                <div>
                                    <h3>Encontrá nuevas posibilidades</h3>
                                    <p>Comprá, vendé e intercambiá hardware en un mismo lugar.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="tr-home-section tr-home-ways">
            <div class="container">
                <header class="tr-home-ways__header">
                    <span class="tr-home-about__eyebrow">EXPLORÁ TRADERIG</span>
                    <h2 class="tr-section__title">
                        Cuatro formas de encontrar tu próximo componente.
                    </h2>
                </header>

                <div class="row g-3">
                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ $catalogUrl }}" class="tr-home-way">
                            <div class="tr-home-way__image">
                                <img src="{{ asset('img/landing/explorar-comprar.png') }}"
                                    alt="Placa de video disponible para comprar" loading="lazy">
                            </div>
                            <div class="tr-home-way__content">
                                <h3><span aria-hidden="true">↗</span> Comprar</h3>
                                <p>Encontrá componentes para mejorar tu computadora.</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ Route::has('listings.create') ? route('listings.create') : $catalogUrl }}"
                            class="tr-home-way">
                            <div class="tr-home-way__image">
                                <img src="{{ asset('img/landing/explorar-vender.png') }}"
                                    alt="Persona preparando componentes para vender" loading="lazy">
                            </div>
                            <div class="tr-home-way__content">
                                <h3><span aria-hidden="true">＋</span> Vender</h3>
                                <p>Publicá las piezas que ya no necesitás.</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ $catalogUrl }}" class="tr-home-way">
                            <div class="tr-home-way__image">
                                <img src="{{ asset('img/landing/explorar-intercambiar.png') }}"
                                    alt="Componentes de computadora para intercambiar" loading="lazy">
                            </div>
                            <div class="tr-home-way__content">
                                <h3><span aria-hidden="true">⇄</span> Intercambiar</h3>
                                <p>Ofrecé un componente y encontrá otro que se adapte a tus necesidades.</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ Route::has('auctions.index') ? route('auctions.index') : $catalogUrl }}"
                            class="tr-home-way">
                            <div class="tr-home-way__image">
                                <img src="{{ asset('img/landing/explorar-subastar.png') }}"
                                    alt="Hardware disponible para participar en subastas" loading="lazy">
                            </div>
                            <div class="tr-home-way__content">
                                <h3><span aria-hidden="true">⌁</span> Subastar</h3>
                                <p>Participá en subastas y descubrí nuevas oportunidades.</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="tr-home-ways__footer">
                    <a href="{{ $catalogUrl }}" class="tr-home-ways__button">
                        Descubrí todas las posibilidades
                    </a>
                </div>
            </div>
        </section>


        <section class="tr-home-section tr-home-community">
            <div class="container">
                <div class="tr-home-community__header">
                    <span class="tr-home-about__eyebrow">UNA COMUNIDAD EN COMÚN</span>
                    <h2 class="tr-section__title">El hardware nos conecta</h2>
                    <p>
                        Cada persona tiene una forma distinta de vivir la tecnología.
                        Traderig reúne a quienes comparten la misma pasión.
                    </p>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <article class="tr-home-community__card">
                            <div class="tr-home-community__image tr-home-community__image--gamers" role="img"
                                aria-label="Espacio de gaming y computadoras">
                                <span>01</span>
                            </div>
                            <div class="tr-home-community__content">
                                <h3>Gamers y entusiastas</h3>
                                <p>
                                    Para quienes buscan mejorar su equipo,
                                    descubrir componentes y llevar su experiencia al siguiente nivel.
                                </p>
                            </div>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="tr-home-community__card">
                            <div class="tr-home-community__image tr-home-community__image--technicians" role="img"
                                aria-label="Trabajo técnico con componentes de computadora">
                                <span>02</span>
                            </div>
                            <div class="tr-home-community__content">
                                <h3>Técnicos y reparadores</h3>
                                <p>
                                    Para quienes trabajan con hardware y necesitan
                                    encontrar piezas, renovar equipos y conectar con otros usuarios.
                                </p>
                            </div>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="tr-home-community__card">
                            <div class="tr-home-community__image tr-home-community__image--sellers" role="img"
                                aria-label="Componentes de computadora preparados para la venta">
                                <span>03</span>
                            </div>
                            <div class="tr-home-community__content">
                                <h3>Ingenieros o Diseñadores</h3>
                                <p>
                                    Para quienes quieren ofrecer sus productos,
                                    llegar a nuevos compradores y darle movimiento a su inventario.
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>


        <section class="tr-home-section tr-home-values">
            <div class="container">
                <div class="tr-home-values__header">
                    <span class="tr-home-about__eyebrow">LO QUE NOS MUEVE</span>

                    <h2>
                        Mucho más que comprar y vender
                        <span>hardware.</span>
                    </h2>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="tr-home-value">
                            <span class="tr-home-value__icon" aria-hidden="true">⇄</span>
                            <h3>PERMUTA</h3>
                            <p>
                                Los componentes pueden encontrar nuevos
                                usuarios y seguir circulando.
                            </p>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="tr-home-value">
                            <span class="tr-home-value__icon" aria-hidden="true">⌖</span>
                            <h3>DIAGNÓSTICO</h3>
                            <p>
                                Información clara y verificable para ayudar
                                a tomar decisiones.
                            </p>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="tr-home-value">
                            <span class="tr-home-value__icon" aria-hidden="true">◎</span>
                            <h3>SINERGIA</h3>
                            <p>
                                Una comunidad que conecta personas con
                                diferentes conocimientos y necesidades.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="tr-home-cta">
            <div class="container">
                <div class="tr-home-cta__banner">
                    <div class="tr-home-cta__content">
                        <span class="tr-home-about__eyebrow">DALE UN NUEVO DESTINO</span>

                        <h2>
                            Tu próximo upgrade
                            <span>empieza acá.</span>
                        </h2>

                        <p>
                            Encontrá componentes, descubrí oportunidades y conectá
                            con la comunidad del hardware.
                        </p>

                        <a href="{{ Route::has('login') ? route('login') : $catalogUrl }}"
                            class="btn btn-primary tr-home-cta__button">
                            INGRESAR A TRADERIG
                        </a>
                    </div>

                    <div class="tr-home-cta__visual" role="img"
                        aria-label="Placa de video representando el mundo del hardware">
                    </div>
                </div>
            </div>
        </section>


    </div>
@endsection